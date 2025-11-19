<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function list()
    {   
        return Category::with('subCategories:id,name,category_id')->orderBy('name', 'asc')->get(['id', 'name']);
    }

    public function all()
    {   
        $formatted = [];

        $categories = Category::with('subCategories:id,name,category_id')->orderBy('id', 'asc')->get();

        foreach ($categories as $category) {
            $formatted[] = [
                'id' => $category->id,
                'name' => $category->name,
                'items' => $category->subCategories
            ];
        }

        return $formatted;
    }

    public function view($id)
    {
        $sub_category = SubCategory::find($id);

        return view('pages.category', [
            'category_id' => $id,
            'category_name' => $sub_category->name
        ]);
    }

    public function new_products()
    {
        return view('pages.category', [
            'category_id' => 0,
            'category_name' => 'New Products'
        ]);
    }

    public function bestsellers()
    {
        return view('pages.category', [
            'category_id' => 'bestsellers',
            'category_name' => 'Best Sellers'
        ]);
    }

    public function seller_products($id)
    {
        $user = User::find($id);

        if (!$user) {
            return view('pages.error', [
                'message' => 'Seller not found'
            ]);
        }

        return view('pages.category', [
            'category_id' => "seller_$id",
            'category_name' => $user->business_name
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $category_id = $data['category_id'];
        $list_id = $data['list_id'];

        $subCategory = SubCategory::find($category_id);
        $subCategory->category_id = $list_id;
        $subCategory->save();

        return response()->json(['message' => 'Category updated']);
    }

}
