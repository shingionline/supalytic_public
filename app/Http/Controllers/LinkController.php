<?php

namespace App\Http\Controllers;

use App\Models\BusinessLink;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    private $limit = 100;

    public function get(Request $request)
    {
        $data = $request->all();
        $search_term = $data['search_term'];

        $contacts = BusinessLink::orderBy('id', 'desc');
        
        if ($search_term) {
            $contacts->where('url', 'like', '%' . $search_term . '%');
        }

        $total = $contacts->count();
        $total = number_format($total, 0, '.', ' ');

        $contacts = $contacts->limit($this->limit)->get();

        return response()->json([
            'contacts' => $contacts,
            'total' => $total
        ]);
    }

}
