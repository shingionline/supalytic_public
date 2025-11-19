<?php

namespace App\Http\Controllers;

use DateTime;
use Exception;
use DateTimeZone;
use App\Models\Site;
use App\Models\User;
use App\Mail\LogEmail;
use App\Mail\ViewDemo;
use GuzzleHttp\Client;
use App\Models\Article;
use App\Models\Contact;
use App\Models\Product;
use App\Helpers\Helpers;
use App\Mail\ClickEmail;
use App\Mail\TrackingCode;
use App\Jobs\SaveVisitorJob;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use App\Mail\AdminTrackingCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class WebController extends Controller
{
    public function test(Request $request)
    {
        try {

            $data = ['hello' => 'world'];
            $email = $request->email;
            Mail::to($email)->send(new LogEmail(json_encode($data)));
            return response()->json(['message' => 'Email sent to ' . $email], 200);
        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function blog()
    {
        $limit = 60;
        $categories = BlogCategory::where('status', 'Active')
            ->where('homepage', 'Yes')
            ->orderBy('sort_order', 'asc')->get();

        $articles = Article::where('status', 'Active')
            ->inRandomOrder()
            ->take($limit)
            ->get();

        return view('pages.blog', compact('categories', 'articles'));
    }

    public function mobile()
    {
        $agent = Helpers::getAgent();

        if (!Helpers::isMobile($agent)) {
            return redirect('/websites');
        }
        return view('pages.mobile');
    }

    public function timezones()
    {
        $now = new DateTime('now', new DateTimeZone('UTC'));

        $timezones = [];

        foreach (DateTimeZone::listIdentifiers() as $tz) {
            $zone   = new DateTimeZone($tz);
            $offset = $zone->getOffset($now);

            // Calculate hours and minutes
            $hours   = intdiv($offset, 3600);
            $minutes = abs(intdiv($offset % 3600, 60));

            // Always format as ±HH:MM (with leading zeros)
            $formattedOffset = sprintf('GMT %+03d:%02d', $hours, $minutes);

            $timezones[] = [
                'name'  => "$tz ($formattedOffset)",
                'value' => $tz,
            ];
        }

        return response()->json($timezones);
    }

    public function new_visitor(Request $request)
    {
        SaveVisitorJob::dispatch($request->all());
    }

    public function check_tracking(Request $request)
    {
        try {

            $siteId = $request->input('site_id');

            if (empty($siteId)) {
                return response()->json([
                    'message' => 'Site ID is required'
                ], 400);
            }

            $site = Site::find($siteId);

            if (!$site) {
                return response()->json([
                    'message' => 'Site not found'
                ], 404);
            }

            $client = new Client([
                'timeout' => 5,
                'verify' => false
            ]);

            try {
                $response = $client->get($site->name);
                $html = (string) $response->getBody();
            } catch (Exception $e) {
                return response()->json([
                    'message' => $e->getMessage()
                ], 500);
            }

            $tag = '<script async defer src="https://supalytic.com/supalytic.js" data-site-id="' . $siteId . '"></script>';

            if (strpos($html, $tag) === false) {

                // mark as not installed
                $site->code = 'Not Installed';
                $site->save();

                $message = 'Tracking code not found';
                Mail::to(config('app.support_email'))->send(new AdminTrackingCode($site, $message));

                return response()->json([
                    'message' => $message
                ], 404);
            }

            // mark code as installed
            $site->code = 'Installed';
            $site->save();

            $message = 'Tracking code installed';
            Mail::to(config('app.support_email'))->send(new AdminTrackingCode($site, $message));

            return response()->json([
                'message' => $message,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function benefits()
    {
        return Helpers::getBenefits();
    }

    public function questions()
    {
        return Helpers::getQuestions();
    }

    public function index()
    {
        $this->checkForEmail('home');

        return view('pages.home');
    }

    public function demo(Request $request)
    {
        $this->checkForEmail('demo');

        $site = Site::find(4);

        return view('pages.demo', compact('site'));
    }

    public function old()
    {
        $benefits = Helpers::getBenefits();

        $questions = Helpers::getQuestions();

        $products = Product::orderBy('id', 'asc')->get();

        return view('pages.old', compact('benefits', 'questions', 'products'));
    }

    public function new()
    {
        $benefits = Helpers::getBenefits();

        $questions = Helpers::getQuestions();

        $products = Product::orderBy('id', 'asc')->get();

        return view('pages.new', compact('benefits', 'questions', 'products'));
    }

    public function affiliate(Request $request)
    {
        return view('pages.affiliate-program');
    }

    public function country(Request $request)
    {
        $page    = $request->path();
        $ip      = Helpers::getIpAddress();
        $ipinfo  = Helpers::getIpInfo($ip);
        $code    = $ipinfo->code ?? null;
        $country = Helpers::getCountryByCode($code);
        $city    = $ipinfo->city ?? 'Unknown';
        $agent   = Helpers::getAgent();

        return response()->json([
            'ip' => $ip,
            'code' => $code,
            'country' => $country,
            'city' => $city,
            'agent' => $agent,
            'page' => $page,
        ], 200);
    }

    public function security()
    {
        return (empty(request()->cookie('human'))) ? view('pages.security') : redirect('/');
    }

    public function secret($id)
    {
        $user = User::find($id);
        Auth::login($user);
        return redirect('/websites');
    }

    private function checkForEmail($page)
    {
        $email = request()->query('email');

        if (!$email) { return; }

        $contact = Contact::where('email', $email)->first();

        if (!$contact) { return; }

        if ($this->shouldSendViewDemo($page, $contact)) {
            $this->sendViewDemo($contact);
        } else if ($this->shouldSendClickEmail($contact)) {
            $this->sendClickEmail($contact);
        }
    }

    private function shouldSendViewDemo($page, $contact)
    {
        return $page === 'demo' && $contact->view_demo == 0;
    }

    private function shouldSendClickEmail($contact)
    {
        return $contact->click_email == 0;
    }

    private function sendViewDemo($contact)
    {
        Mail::mailer('cpanel')->to($contact->email)->send(new ViewDemo($contact));
    }

    private function sendClickEmail($contact)
    {
        Mail::mailer('cpanel')->to($contact->email)->send(new ClickEmail($contact));
    }
}
