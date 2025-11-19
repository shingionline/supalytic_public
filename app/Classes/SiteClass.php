<?php

namespace App\Classes;

use Exception;
use Carbon\Carbon;
use App\Models\Site;
use App\Models\SiteVisitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteClass
{
    protected $site_id;
    protected $request;
    protected $filter;
    protected $rangeText;
    protected $user;
    protected $timezone;

    public function __construct(Request $request)
    {
        $this->site_id = $request->site_id ?? null;
        $this->request = $request;
        $this->filter = $request->filter ?? 'All time';
        $this->rangeText = $request->rangeText ?? null;
        $this->user = Auth::user();
        $this->timezone = $this->user->timezone ?? 'UTC';
    }

    public function list()
    {
        try {
            $user = Auth::user();
            $query = Site::with('user')->orderByDesc('id');

            if ($user->account !== 'Admin') {
                $query->where('user_id', $user->id);
            }

            $sites = $query->get();

            return response()->json([
                'sites' => $this->formatSites($sites),
                'rangeText' => $this->rangeText($sites->first()),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format sites with visitor counts
     */
    protected function formatSites($sites)
    {
        $data = [];

        foreach ($sites as $site) {
            $visitors = $this->getTotal(new SiteVisitor, $site);

            $data[] = [
                'id' => $site->id,
                'name' => $site->name,
                'code' => $site->code,
                'visitors' => $visitors,
            ];
        }

        return $data;
    }

    public function getTotal($model, $site)
    {
        $dates = $this->getDates($this->filter);

        $startDate = $dates->start;
        $endDate   = $dates->end;

        $query = $model::where('site_id', $site->id)
            ->where('isbot', false)
            ->distinct('ip');

        if (!is_null($startDate) && !is_null($endDate)) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->count('ip');
    }

    public function getDates($filter)
    {
        $now = Carbon::now($this->timezone);
        $today = Carbon::today($this->timezone);
        $yesterday = Carbon::yesterday($this->timezone);

        [$start, $end] = match ($filter) {
            'Today' => [
                $today->copy()->startOfDay(),
                $today->copy()->endOfDay(),
            ],

            'Yesterday' => [
                $yesterday->copy()->startOfDay(),
                $yesterday->copy()->endOfDay(),
            ],

            'This week' => [
                $now->copy()->startOfWeek(Carbon::SUNDAY),
                $now->copy()->endOfWeek(Carbon::SATURDAY),
            ],

            'Last week' => [
                $now->copy()->startOfWeek(Carbon::SUNDAY)->subWeek(),
                $now->copy()->endOfWeek(Carbon::SATURDAY)->subWeek(),
            ],

            'This month' => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ],

            'Last month' => [
                $now->copy()->startOfMonth()->subMonth(),
                $now->copy()->startOfMonth()->subMonth()->endOfMonth(),
            ],

            'This year' => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
            ],

            'Last year' => [
                $now->copy()->startOfYear()->subYear(),
                $now->copy()->startOfYear()->subYear()->endOfYear(),
            ],

            default => [null, null],
        };

        // Convert to UTC for database queries
        return (object) [
            'start' => $start?->copy()->timezone('UTC'),
            'end'   => $end?->copy()->timezone('UTC'),
        ];
    }

    protected function rangeText()
    {
        $now = Carbon::now($this->timezone);
        $today = Carbon::today($this->timezone);
        $yesterday = Carbon::yesterday($this->timezone);

        // Correct anchoring logic for week and month calculations
        $thisWeekStart = $now->copy()->startOfWeek(Carbon::SUNDAY);
        $thisWeekEnd   = $now->copy()->endOfWeek(Carbon::SATURDAY);

        $lastWeekStart = $now->copy()->startOfWeek(Carbon::SUNDAY)->subWeek();
        $lastWeekEnd   = $now->copy()->endOfWeek(Carbon::SATURDAY)->subWeek();

        $thisMonthStart = $now->copy()->startOfMonth();
        $thisMonthEnd   = $now->copy()->endOfMonth();

        $lastMonthStart = $now->copy()->startOfMonth()->subMonth();
        $lastMonthEnd   = $now->copy()->startOfMonth()->subMonth()->endOfMonth();

        $thisYear = $now->copy()->startOfYear();
        $lastYear = $now->copy()->startOfYear()->subYear();

        return match ($this->filter) {
            'Today'      => $today->format('d M Y'),
            'Yesterday'  => $yesterday->format('d M Y'),
            'This week'  => $thisWeekStart->format('d M Y') . ' - ' . $thisWeekEnd->format('d M Y'),
            'Last week'  => $lastWeekStart->format('d M Y') . ' - ' . $lastWeekEnd->format('d M Y'),
            'This month' => $thisMonthStart->format('F Y'),
            'Last month' => $lastMonthStart->format('F Y'),
            'This year'  => $thisYear->format('Y'),
            'Last year'  => $lastYear->format('Y'),
            default      => null,
        };
    }

    /*
    public function getDates($filter)
    {
        $now = Carbon::now($this->timezone);
        $today = Carbon::today($this->timezone);
        $yesterday = Carbon::yesterday($this->timezone);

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
    protected function rangeText()
    {
        $now = Carbon::now($this->timezone);
        $today = Carbon::today($this->timezone);
        $yesterday = Carbon::yesterday($this->timezone);

        $thisWeekStart = $now->copy()->startOfWeek(Carbon::SUNDAY);
        $thisWeekEnd = $now->copy()->endOfWeek(Carbon::SATURDAY);
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek(Carbon::SUNDAY);
        $lastWeekEnd = $now->copy()->subWeek()->endOfWeek(Carbon::SATURDAY);
        $lastMonth = $now->copy()->subMonth();
        $lastYear = $now->copy()->subYear();

        return match ($this->filter) {
            'Today'       => $today->format('d M Y'),
            'Yesterday'   => $yesterday->format('d M Y'),
            'This week'   => $thisWeekStart->format('d M Y') . ' - ' . $thisWeekEnd->format('d M Y'),
            'Last week'   => $lastWeekStart->format('d M Y') . ' - ' . $lastWeekEnd->format('d M Y'),
            'This month'  => $now->format('F Y'),
            'Last month'  => $lastMonth->format('F Y'),
            'This year'   => $now->year,
            'Last year'   => $lastYear->year,
            default       => null,
        };
    }
    */
}
