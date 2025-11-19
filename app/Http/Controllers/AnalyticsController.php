<?php

namespace App\Http\Controllers;

use App\Helpers\Helpers;
use App\Jobs\BroadcastJob;
use App\Models\ProductView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function index()
    {
        return view('pages.analytics');
    }

    public function get(Request $request)
    {
        $data = $request->all();

        $type = $data['type'];

        return ($type == 'list') ? $this->list() : $this->group();

    }

    public function list()
    {
        $viewsFormated = [];

        $views = ProductView::orderBy('id', 'desc')
                            ->with(['product' => function ($query) {
                                $query->withTrashed();
                            }])
                            ->take(100)
                            ->get();

        foreach ($views as $view) {

            $view->agent_logo = Helpers::getAgentLogo($view->agent);
            
            $country_flag = strtolower(str_replace(' ', '-', $view->country)) . '.svg';

            $row = [
                'id' => $view->id,
                'ip' => $view->ip,
                'product' => $view->product,
                'country' => $view->country,
                'city' => $view->city,
                'country_flag' => $country_flag,
                'agent' => $view->agent,
                'agent_logo' => $view->agent_logo,
                'created_at' => $view->created_at,
            ];

            array_push($viewsFormated, $row);

            }

        return $viewsFormated;
    }

    public function group()
    {
        $viewsFormated = [];

        $views = ProductView::select('product_id', DB::raw('COUNT(*) as views'), 'country')
                ->with(['product' => function ($query) {
                    $query->withTrashed();
                }])
                ->groupBy('product_id', 'country')
                ->orderBy('views', 'DESC')
                ->take(100)
                ->get();

        foreach ($views as $view) {

            $view->agent_logo = Helpers::getAgentLogo($view->agent);
            
            $country_flag = strtolower(str_replace(' ', '-', $view->country)) . '.svg';

            $row = [
                'product' => $view->product,
                'views' => $view->views,
                'country' => $view->country,
                'country_flag' => $country_flag,
            ];

            array_push($viewsFormated, $row);

            }

        return $viewsFormated;
    }

}
