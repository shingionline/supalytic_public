<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;

class CatController extends Controller
{
    public function list($id)
    {
        return SubCategory::where('category_id', $id)->orderBy('name', 'asc')->get(['id', 'name']);
    }

    public function view($id)
    {
        $category = Category::find($id);

        return view('pages.cat', [
            'category_id' => $id,
            'category_name' => $category->name
        ]);
    }

}
