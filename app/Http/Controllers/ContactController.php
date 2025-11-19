<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Contact;
use App\Models\Visitor;
use App\Helpers\Helpers;
use App\Mail\MarketingEmail;
use App\Jobs\BroadcastJob;
use App\Mail\ContactEmail;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactEmail as ContactEmailModel;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $timezone = $user->timezone;

        if (is_null($timezone)) {
            $redirect = request()->getRequestUri();
            return view('pages.timezone', compact('user', 'redirect'));
        }

        $search_term = $request->query('q') ?? '';

        return view('pages.contacts', compact('search_term'));
    }

    public function agents(Request $request)
    {
        $limit = $request->limit;

        return Visitor::where('agent', 'like', '%macintosh%')
            ->orWhere('agent', 'like', '%windows%')
            ->orWhere('agent', 'like', '%linux%')
            ->where('agent', 'not like', '%bot%')
            ->where('agent', 'not like', '%android%')
            ->where('agent', 'not like', '%phone%')
            ->where('agent', 'not like', '%mobile%')
            ->where('agent', 'not like', '%android%')
            ->where('agent', 'not like', '%google%')
            ->where('agent', 'not like', '%crawl%')
            ->where('agent', 'not like', '%headless%')
            ->groupBy('agent')
            ->inRandomOrder()
            ->take($limit)
            ->get(['agent']);
    }

    public function process(Request $request)
    {
        $limit = $request->limit;

        $results = $this->fetchCategories($limit);

        if ($results->isEmpty()) {
            $this->resetCategories();
            $results = $this->fetchCategories($limit);
        }

        return $results;
    }

    protected function fetchCategories($limit)
    {
        return SubCategory::whereNull('checked')
            ->inRandomOrder()
            ->take($limit)
            ->get();
    }

    protected function resetCategories()
    {
        SubCategory::whereNotNull('checked')->update([
            'checked' => null,
            'emails' => null,
        ]);
    }

    public function save(Request $request)
    {
        try {

            $skipped = 0;
            $added   = 0;
            $keyword = $request->keyword;

            $emails = $request->emails;

            foreach ($emails as $email) {

                // lowercase email
                $email = trim(strtolower($email));

                // check if email format is valid
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $skipped++;
                    continue;
                }

                // skip if email does not end with '.co.za'
                // if (!Helpers::endsWith($email, '.co.za')) {
                //     $skipped++;
                //     continue;
                // }

                // check if email is valid
                $valid = Helpers::verifyEmail($email);
                if (!$valid) {
                    $skipped++;
                    continue;
                }

                // check if email exists
                $contact = Contact::where('email', $email)->first();
                if ($contact) {
                    $skipped++;
                    continue;
                }

                Contact::create([
                    'email' => $email,
                    'business' => 'Business',
                ]);

                $broadcasts = [
                    ['channel' => 'contacts', 'data' => $email, 'event' => 'NewContact'],
                ];

                BroadcastJob::dispatch($broadcasts);

                $added++;
            }

            // update category
            SubCategory::where('name', $keyword)->update(
                ['checked' => 'yes', 'emails' => count($emails)]
            );

            // output
            return [
                'added' => $added,
                'skipped' => $skipped,
                'date' => date('Y-m-d H:i:s')
            ];
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    public function get(Request $request)
    {
        $limit = 100;
        $search_term = $request->input('search_term');
        $status = $request->input('status');
        $user = Auth::user();

        $contactsQuery = Contact::whereNotNull('business');

        $contactsQuery = ($status === 'Clicked') 
        ? $contactsQuery->where('click_email', 1)
        : $contactsQuery->where('status', $status);

        // filter by search term
        if (!empty($search_term)) {
            $contactsQuery->where(function ($query) use ($search_term) {
                $query->where('email', 'like', '%' . $search_term . '%')
                    ->orWhere('business', 'like', '%' . $search_term . '%')
                    ->orWhere('category', 'like', '%' . $search_term . '%')
                    ->orWhere('location', 'like', '%' . $search_term . '%');
            });
        }

        $total = $contactsQuery->count();

        $sqlQuery = Str::replaceArray('?', $contactsQuery->getBindings(), $contactsQuery->toSql());

        $contacts = $contactsQuery->orderBy('updated_at', 'desc')->take($limit)->get();

        return [
            'contacts' => $contacts,
            'total' => $total,
            'timezone' => $user->timezone,
            'sqlQuery' => $sqlQuery
        ];
    }

    public function unsubscribe(Request $request)
    {
        try {

            $data = $request->all();

            $contact = $data['contact'];

            $contact = json_decode(json_encode($contact));

            $contact = Contact::find($contact->id);

            $contact->status = 'Unsubscribed';
            $contact->save();

            return response()->json([
                'success' => true,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function send_email(Request $request)
    {
        try {

            $data = $request->all();

            $contact = $data['contact'];

            $contact = json_decode(json_encode($contact));

            Mail::mailer('julia')->to($contact->email)->send(new MarketingEmail($contact));

            return response()->json([
                'success' => true,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function emails(Request $request)
    {
        $data = $request->all();
        $search_term = $data['search_term'];

        $emails = ContactEmailModel::orderBy('updated_at', 'desc');

        if ($search_term) {
            $emails->where('name', 'like', '%' . $search_term . '%');
            $emails->orWhere('email', 'like', '%' . $search_term . '%');
            $emails->orWhere('subject', 'like', '%' . $search_term . '%');
        }

        return $emails->get();
    }

    public function delete(Request $request)
    {
        try {

            $data = $request->all();
            $contact_id = $data['contact']['id'];
            $contact = Contact::find($contact_id);
            $contact->emails()->delete();
            $contact->delete();

            // $broadcasts = [
            //     ['channel' => 'contacts', 'event' => 'UpdateContacts'],
            //     ['channel' => 'contacts', 'event' => 'UpdateEmails'],
            // ];

            // BroadcastJob::dispatch($broadcasts);

            return response()->json([
                'success' => true,
                'message' => 'Deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function update(Request $request)
    {
        try {

            $data = $request->all();

            $contact_id = $data['contact']['id'];
            $email = trim($data['contact']['email']);
            $business = trim($data['contact']['business']);
            $category = trim($data['contact']['category']);
            $location = trim($data['contact']['location']);
            $status = $data['contact']['status'];
            $notes = $data['contact']['notes'];

            $data = [
                'business' => $business,
                'category' => $category,
                'location' => $location,
                'notes' => $notes,
                'status' => $status,
            ];

            // check if email is valid
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'message' => 'Invalid email'
                ], 400);
            }

            /*
            $contact = Contact::where('email', $email)->where('id', '!=', $contact_id)->first();

            if ($contact) {
                Contact::where('email', $email)->update($data);

                return response()->json([
                    'message' => 'Contact updated'
                ], 200);
            }
            */

            // update contact
            Contact::where('email', $email)->update($data);

            return response()->json([
                'message' => 'Contact updated',
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function new(Request $request)
    {
        try {

            $business = trim($request->contact['business']);
            $email    = strtolower(trim($request->contact['email']));
            $category = trim($request->contact['category']);

            $data = [
                'business' => $business,
                'category' => $category,
                'location' => 'Unknown',
                'email'    => $email
            ];

            // check if email format is valid
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'message' => 'Invalid email'
                ], 400);
            }

            // check if email is valid
            $valid = Helpers::verifyEmail($email);

            if (!$valid) {
                return response()->json([
                    'message' => 'No MX records found'
                ], 400);
            }

            // check if email already exists
            $contact = Contact::where('email', $email)->first();

            // check for existing contact
            if ($contact) {
                Contact::where('email', $email)->update($data);

                return response()->json([
                    'message' => 'Contact updated',
                ], 200);
            }

            // create new contact
            Contact::create($data);

            return response()->json([
                'message' => 'Contact created',
                'contact' => $contact
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
