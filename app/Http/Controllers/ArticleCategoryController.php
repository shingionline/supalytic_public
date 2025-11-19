<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\BlogCategory;
use App\Models\ServiceCategory;

class ArticleCategoryController extends Controller
{
    public function get_categories()
    {
        $categories = BlogCategory::where('status','Active')->orderBy('name', 'asc')->get();
        return $categories;
    }

    public function get_services()
    {
        $categories = ServiceCategory::orderBy('name', 'asc')->get();
        return $categories;
    }

    public function category_page($category_id)
    {
        $limit = 60;
        $category = BlogCategory::find($category_id);
        $articles = Article::where('status','Active')
                           ->where('category_id', $category_id)
                           ->inRandomOrder()
                           ->take($limit)
                           ->get();

        return view('pages.article-category', compact('category', 'articles'));
    }

}
