<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Site;
use App\Models\User;
use App\Helpers\Helpers;
use App\Classes\SiteClass;
use App\Models\SiteVisitor;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;

class SiteController extends Controller
{

    public function delete(Request $request)
    {
        try {

            $site_id = $request->id;

            // cannot delete site with id 1
            if ($site_id == 1) {
                return response()->json(['message' => 'This site cannot be deleted'], 400);
            }

            // get the site
            $site = Site::find($request->id);

            // check if site exists
            if (!$site) {
                return response()->json(['message' => 'Site not found'], 404);
            }

            // delete visitors
            $site->visitors()->delete();

            // delete the site
            $site->delete();

            return response()->json(['message' => 'Site deleted successfully'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function new(Request $request)
    {
        try {

            $name = strtolower($request->name);

            // remove http:// or https:// and www.
            $name = preg_replace('/^(https?:\/\/)?(www\.)?/', '', $name);

            // if any / is present, remove everything after the first /
            $name = explode('/', $name)[0];

            // remove trailing slash
            $name = rtrim($name, '/');

            // check domain format
            if (!preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i', $name)) {
                return response()->json(['message' => 'Invalid domain format'], 400);
            }

            // check A record
            if (!checkdnsrr($name, 'A')) {
                return response()->json(['message' => 'Website cannot be reached'], 400);
            }

            $site = new Site();
            $site->name = $name;
            $site->user_id = Auth::id();
            $site->save();

            return response()->json([
                'message' => 'Site created successfully',
                'site' => $site
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function visitors(Request $request)
    {
        $limit = 20;
        $search_term = $request->input('search_term');
        $user = Auth::user();
        $timezone = $user->timezone ?? 'UTC';

        $visitorsFormated = [];

        $visitors = SiteVisitor::where('site_id', $request->site_id)
            ->where('isbot', $request->isbot)
            ->with('site.user');

        if (!empty($search_term)) {
            $visitors->where(function ($query) use ($search_term) {
                $query->where('referrer', 'like', '%' . $search_term . '%')
                    ->orWhere('ip', 'like', '%' . $search_term . '%')
                    ->orWhere('title', 'like', '%' . $search_term . '%')
                    ->orWhere('url', 'like', '%' . $search_term . '%')
                    ->orWhere('country', 'like', '%' . $search_term . '%')
                    ->orWhere('city', 'like', '%' . $search_term . '%')
                    ->orWhere('agent', 'like', '%' . $search_term . '%');
            });
        }

        $visitors = $visitors->orderBy('created_at', 'desc')->take($limit)->get();

        foreach ($visitors as $visitor) {

            $visitor->agentLogo = Helpers::getAgentLogo($visitor->agent);

            // set country countryFlag
            $countryFlag = strtolower(str_replace(' ', '-', $visitor->country)) . '.svg';

            // check if file exists in /images/flags/svg/
            if (!file_exists(public_path('images/flags/svg/' . $countryFlag))) {
                $countryFlag = 'unknown.svg';
            }

            $row = [
                'id' => $visitor->id,
                'ip' => $visitor->ip,
                'title' => $visitor->title,
                'url' => $visitor->url,
                'country' => $visitor->country,
                'city' => $visitor->city,
                'countryCode' => $visitor->country_code,
                'countryFlag' => $countryFlag,
                'referrer' => $visitor->referrer,
                'agent' => $visitor->agent,
                'agentLogo' => $visitor->agentLogo,
                'created_at' => $visitor->created_at,
            ];

            array_push($visitorsFormated, $row);
        }

        return ['timezone' => $timezone, 'visitors' => $visitorsFormated];
    }

    public function index()
    {
        $user = User::find(Auth::user()->id);
        $timezone = $user->timezone;

        if (is_null($timezone)) {
            $redirect = request()->getRequestUri();
            return view('pages.timezone', compact('user', 'redirect'));
        }

        $user_id = $user->id;
        $days_left = $user->days_left();
        $subscriptions = Subscription::where('user_id', $user_id)->get();
        $enabled = ($days_left > 0 || $subscriptions->count() > 0) ? 1 : 0;

        return view('pages.websites', compact('user_id', 'days_left', 'enabled', 'subscriptions'));
    }

    public function view($site_id)
    {
        $user = Auth::user();
        $account = $user->account;
        $isAdmin = ($account == 'Admin') ? true : false;
        $site = Site::find($site_id);
        $isOwner = ($site->user_id == $user->id) ? true : false;

        if ($isAdmin || $isOwner) {
            return view('pages.view-site', compact('site'));
        } else {
            return view('pages.not-authorised');
        }
    }

    public function single($id)
    {
        $data = [];

        return response()->json($data, 200);
    }

    public function list(Request $request)
    {
        return (new SiteClass($request))->list();
    }

    public function summary(Request $request)
    {
        try {
            $range = $request->range;
            $site_id = $request->site_id;
            $site = Site::find($site_id);
            $user = Auth::user();
            $timezone = ($user) ? $user->timezone1 : 'UTC';

            return response()->json([
                'value' => $this->getTotal(new SiteVisitor, $site, $range),
                'rangeText' => $this->rangeText($range, $timezone),
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function getTotal($model, $site, $range)
    {
        $dates = $this->getDates($range);

        if ($dates->start && $dates->end) {
            return $model::where('site_id', $site->id)
                ->where('isbot', false)
                ->whereBetween('created_at', [$dates->start, $dates->end])
                ->distinct('ip')
                ->count('ip');
        }

        return 0;
    }

    public function getDates($filter)
    {
        $user = Auth::user();
        $timezone = $user->timezone ?? 'UTC';
        $now = Carbon::now($timezone);
        $today = Carbon::today($timezone);
        $yesterday = Carbon::yesterday($timezone);

        // Safe month/year references
        $lastMonth = $now->copy()->subMonthNoOverflow();
        $lastYear = $now->copy()->subYear();

        [$start, $end] = match ($filter) {
            'Today'        => [$today->copy()->startOfDay(), $today->copy()->endOfDay()],
            'Yesterday'    => [$yesterday->copy()->startOfDay(), $yesterday->copy()->endOfDay()],
            'This week'    => [$now->copy()->startOfWeek(Carbon::SUNDAY), $now->copy()->endOfWeek(Carbon::SATURDAY)],
            'Last week'    => [
                $now->copy()->subWeek()->startOfWeek(Carbon::SUNDAY),
                $now->copy()->subWeek()->endOfWeek(Carbon::SATURDAY)
            ],
            'This month'   => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'Last month'   => [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()],
            'This year'    => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'Last year'    => [$lastYear->copy()->startOfYear(), $lastYear->copy()->endOfYear()],
            default        => [null, null],
        };

        // Convert to UTC for DB queries
        return (object) [
            'start' => $start?->copy()->timezone('UTC'),
            'end'   => $end?->copy()->timezone('UTC'),
        ];
    }


    protected function rangeText($range, $timezone)
    {
        $now = Carbon::now($timezone);
        $today = Carbon::today($timezone);
        $yesterday = Carbon::yesterday($timezone);

        // Safe offsets
        $thisWeekStart = $now->copy()->startOfWeek(Carbon::SUNDAY);
        $thisWeekEnd   = $now->copy()->endOfWeek(Carbon::SATURDAY);
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek(Carbon::SUNDAY);
        $lastWeekEnd   = $now->copy()->subWeek()->endOfWeek(Carbon::SATURDAY);
        $lastMonth     = $now->copy()->subMonthNoOverflow();
        $lastYear      = $now->copy()->subYear();

        $formatRange = fn($start, $end) =>
        $start->format('F') === $end->format('F')
            ? "{$start->format('j')} - {$end->format('j M')}"
            : "{$start->format('j M')} - {$end->format('j M')}";

        return match ($range) {
            'Today'       => $today->format('j M'),
            'Yesterday'   => $yesterday->format('j M'),
            'This week'   => $formatRange($thisWeekStart, $thisWeekEnd),
            'Last week'   => $formatRange($lastWeekStart, $lastWeekEnd),
            'This month'  => $now->format('M Y'),
            'Last month'  => $lastMonth->format('M Y'),
            'This year'   => $now->year,
            'Last year'   => $lastYear->year,
            default       => null,
        };
    }

    /*
    public function getDates($filter)
    {
        $user = Auth::user();
        $timezone = $user->timezone ?? 'UTC';
        $now = Carbon::now($timezone);
        $today = Carbon::today($timezone);
        $yesterday = Carbon::yesterday($timezone);

        [$start, $end] = match ($filter) {
            'Today'        => [$today->copy()->startOfDay(), $today->copy()->endOfDay()],
            'Yesterday'    => [$yesterday->copy()->startOfDay(), $yesterday->copy()->endOfDay()],
            'This week'    => [$now->copy()->startOfWeek(Carbon::SUNDAY), $now->copy()->endOfWeek(Carbon::SATURDAY)],
            'Last week'    => [$now->copy()->subWeek()->startOfWeek(Carbon::SUNDAY), $now->copy()->subWeek()->endOfWeek(Carbon::SATURDAY)],
            'This month'   => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'Last month'   => [$now->copy()->subMonth()->startOfMonth(), $now->copy()->subMonth()->endOfMonth()],
            'This year'    => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'Last year'    => [$now->copy()->subYear()->startOfYear(), $now->copy()->subYear()->endOfYear()],
            default        => [null, null],
        };

        // Convert back to UTC for database queries
        return (object) [
            'start' => $start?->copy()->timezone('UTC'),
            'end'   => $end?->copy()->timezone('UTC'),
        ];
    }
    */

    /*
    protected function rangeText($range, $timezone)
    {
        $now = Carbon::now($timezone);
        $today = Carbon::today($timezone);
        $yesterday = Carbon::yesterday($timezone);

        $thisWeekStart = $now->copy()->startOfWeek(Carbon::SUNDAY);
        $thisWeekEnd = $now->copy()->endOfWeek(Carbon::SATURDAY);
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek(Carbon::SUNDAY);
        $lastWeekEnd = $now->copy()->subWeek()->endOfWeek(Carbon::SATURDAY);
        $lastMonth = $now->copy()->subMonth();
        $lastYear = $now->copy()->subYear();

        return match ($range) {
            'Today'       => $today->format('j M'),
            'Yesterday'   => $yesterday->format('j M'),

            'This week'   => $thisWeekStart->format('F') === $thisWeekEnd->format('F')
                ? $thisWeekStart->format('j') . ' - ' . $thisWeekEnd->format('j M')
                : $thisWeekStart->format('j M') . ' - ' . $thisWeekEnd->format('j M'),

            'Last week'   => $lastWeekStart->format('F') === $lastWeekEnd->format('F')
                ? $lastWeekStart->format('j') . ' - ' . $lastWeekEnd->format('j M')
                : $lastWeekStart->format('j M') . ' - ' . $lastWeekEnd->format('j M'),

            'This month'  => $now->format('M Y'),
            'Last month'  => $lastMonth->format('M Y'),
            'This year'   => $now->year,
            'Last year'   => $lastYear->year,
            default       => null,
        };
    }
    */

    public function graph(Request $request)
    {
        $numDays = 30;
        $site_id = $request->site_id;
        $user = Auth::user();
        $timezone = $user->timezone ?? 'UTC';
        $offset = Carbon::now($timezone)->format('P'); // e.g. "+02:00"

        $end = Carbon::now($timezone)->endOfDay();                     // today
        $start = $end->copy()->subDays($numDays - 1)->startOfDay();    // go backwards
        $startDate = $start->format('Y-m-d');
        $endDate = $end->copy()->addDay()->format('Y-m-d');            // exclusive bound

        $sql = "
    WITH RECURSIVE seq AS (
        SELECT 0 AS n
        UNION ALL
        SELECT n + 1 FROM seq WHERE n + 1 < ?
    )
    SELECT
        DATE_FORMAT(DATE_ADD(?, INTERVAL n DAY), '%Y-%m-%d') AS day,
        COALESCE(v.visitors, 0) AS visitors
    FROM seq
    LEFT JOIN (
        SELECT
            DATE(CONVERT_TZ(created_at, '+00:00', ?)) AS day,
            COUNT(DISTINCT ip) AS visitors
        FROM site_visitors
        WHERE site_id = ?
          AND isbot = 0
          AND created_at >= CONVERT_TZ(?, ?, '+00:00')
          AND created_at <  CONVERT_TZ(?, ?, '+00:00')
        GROUP BY day
    ) v ON v.day = DATE_FORMAT(DATE_ADD(?, INTERVAL seq.n DAY), '%Y-%m-%d')
    ORDER BY day;
    ";

        $bindings = [
            $numDays,    // seq limit
            $startDate,  // base date
            $offset,     // grouping offset
            $site_id,
            $startDate,  // range start
            $offset,
            $endDate,    // range end
            $offset,
            $startDate   // join condition
        ];

        $results = DB::select($sql, $bindings);

        $data = array_map(function ($row) {
            return [
                'date' => Carbon::parse($row->day)->format('j M Y'),
                'visitors' => (int) $row->visitors,
            ];
        }, $results);

        return response()->json($data, 200);
    }

    public function graphDummy()
    {
        try {
            $data = [
                ['date' => '22 Aug 2025', 'visitors' => 85],
                ['date' => '23 Aug 2025', 'visitors' => 70],
                ['date' => '24 Aug 2025', 'visitors' => 95],
                ['date' => '25 Aug 2025', 'visitors' => 80],
                ['date' => '26 Aug 2025', 'visitors' => 90],
                ['date' => '27 Aug 2025', 'visitors' => 65],
                ['date' => '28 Aug 2025', 'visitors' => 75],
                ['date' => '29 Aug 2025', 'visitors' => 88],
                ['date' => '30 Aug 2025', 'visitors' => 92],
                ['date' => '31 Aug 2025', 'visitors' => 70],
                ['date' => '1 Sep 2025', 'visitors' => 85],
                ['date' => '2 Sep 2025', 'visitors' => 78],
                ['date' => '3 Sep 2025', 'visitors' => 90],
                ['date' => '4 Sep 2025', 'visitors' => 65],
                ['date' => '5 Sep 2025', 'visitors' => 95],
                ['date' => '6 Sep 2025', 'visitors' => 80],
                ['date' => '7 Sep 2025', 'visitors' => 88],
                ['date' => '8 Sep 2025', 'visitors' => 72],
                ['date' => '9 Sep 2025', 'visitors' => 100],
                ['date' => '10 Sep 2025', 'visitors' => 75],
                ['date' => '11 Sep 2025', 'visitors' => 85],
                ['date' => '12 Sep 2025', 'visitors' => 95],
                ['date' => '13 Sep 2025', 'visitors' => 70],
                ['date' => '14 Sep 2025', 'visitors' => 80],
                ['date' => '15 Sep 2025', 'visitors' => 92],
                ['date' => '16 Sep 2025', 'visitors' => 78],
                ['date' => '17 Sep 2025', 'visitors' => 88],
                ['date' => '18 Sep 2025', 'visitors' => 65],
                ['date' => '19 Sep 2025', 'visitors' => 100],
                ['date' => '20 Sep 2025', 'visitors' => 85],
            ];

            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function data(Request $request)
    {
        $limit = 20;
        $type = $request->type;
        $site_id = $request->site_id;
        $countryData = [];
        $browserData = [];

        if ($type == 'browser') {

            $data = SiteVisitor::selectRaw("
        CASE
            WHEN agent LIKE '%mobile%' THEN 'Mobile'
            WHEN agent LIKE '%Chrome%' AND agent NOT LIKE '%Chromium%' THEN 'Chrome'
            WHEN agent LIKE '%Safari%' AND agent NOT LIKE '%Chrome%' AND agent NOT LIKE '%Chromium%' THEN 'Safari'
            WHEN agent LIKE '%Firefox%' THEN 'Firefox'
            WHEN agent LIKE '%Edge%' THEN 'Edge'
            WHEN agent LIKE '%OPR%' OR agent LIKE '%Opera%' THEN 'Opera'
            WHEN agent LIKE '%MSIE%' OR agent LIKE '%Trident%' THEN 'Internet Explorer'
            WHEN agent LIKE '%Chromium%' THEN 'Chromium'
            WHEN agent LIKE '%SamsungBrowser%' THEN 'Samsung Internet'
            WHEN agent LIKE '%UCBrowser%' THEN 'UC Browser'
            WHEN agent LIKE '%YaBrowser%' THEN 'Yandex Browser'
            WHEN agent LIKE '%Brave%' THEN 'Brave'
            ELSE 'Other'
        END as name,
        COUNT(*) as count
    ")
                ->where('site_id', $site_id)
                ->where('isbot', 0)
                ->groupBy('name')
                ->orderBy('count', 'desc')
                ->take($limit)
                ->get();

            foreach ($data as $row) {
                $countryCode = strtolower(Helpers::getCountryCode($row->name));

                $countryCode = $countryCode ?? null;

                $browserData[] = [
                    'name' => $row->name,
                    'count' => $row->count,
                    'icon' => Helpers::getAgentLogo($row->name),
                ];
            }
            $data = $browserData;
        } else {

            $data = SiteVisitor::select($type . ' as name', DB::raw('count(*) as count'))
                ->where('site_id', $site_id)
                ->where('isbot', 0)
                ->groupBy($type)
                ->orderBy('count', 'desc')
                ->take($limit)
                ->get();
        }


        if ($type == 'country') {
            foreach ($data as $row) {
                $countryCode = strtolower(Helpers::getCountryCode($row->name));

                $countryCode = $countryCode ?? null;

                $countryData[] = [
                    'name' => $row->name,
                    'count' => $row->count,
                    'countryCode' => $countryCode
                ];
            }
            $data = $countryData;
        }

        return response()->json($data, 200);
    }
}
