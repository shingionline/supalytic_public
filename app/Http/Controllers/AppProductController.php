<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class AppProductController extends Controller
{

    public function search(Request $request)
    {   
        $limit = 20;
        
        $search_term = $request->search_term;

        $subCategoryIds = SubCategory::where('name', 'like', '%' . $search_term . '%')->pluck('id');

        $products = Product::selectRaw('id, name, price, description')
                ->where('status', 'Approved')
                ->where(function ($query) use ($search_term) {
                    foreach (explode(' ', $search_term) as $term) {
                        $query->where('name', 'LIKE', '%' . $term . '%');
                    }
                })
                ->orWhereIn('sub_category_id', $subCategoryIds)
                ->orderByDesc('id');

        $products = $products->take($limit)->get();

        return $this->formatProducts($products);
    }
    
    public function latest()
    {   
        $limit = 20;

        $products = Product::take($limit)->orderBy('id','desc')->get();

        return $this->formatProducts($products);
    }

    private function formatProducts($products)
    {
        $formatted = [];

        foreach ($products as $product) {
            $formatted[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'description' => strip_tags($product->description),
                'image' => $product->images[0]->url ?? null,
            ];
        }

        return $formatted;
    }
}
