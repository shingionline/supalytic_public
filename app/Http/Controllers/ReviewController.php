<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Review;
use App\Models\ProductView;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function update(Request $request)
    {
        try {

            $product_id = $request->product_id;
            $numReviews = $request->numReviews;

            ProductView::where('product_id', $product_id)->update([
                'reviews' => $numReviews,
            ]);

            return response()->json([
                'message' => 'Product views table updated',
                'product_id' => $product_id,
                'number_of_reviews' => $numReviews,
                'date' => date('Y-m-d H:i:s'),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function top()
    {
        return ProductView::with(['product' => function ($query) {
                        $query->withTrashed();
                        }])
                        ->groupBy('product_id')
                        ->orderBy('reviews', 'desc')
                        ->take(100)
                        ->get();
    }

    public function create(Request $request)
    {
        try {

            $product_id = $request->product_id;
            $reviews = $request->reviews;

            $reviews = array_reduce($reviews, 'array_merge', []);

            foreach ($reviews as $review) {

                $review_date = date('Y-m-d', strtotime($review['date']));

                $days = isset($review['days']) ? $review['days'] : 0;

                Review::firstOrCreate([
                    'product_id' => $product_id,
                    'stars' => $review['stars'],
                    'name' => $review['name'],
                    'review_date' => $review_date,
                    'comment' => $review['comment'],
                    'days' => $days,
                ]);
            }

            return response()->json([
                'message' => 'Reviews added',
                'product_id' => $product_id,
                'number_of_reviews' => count($reviews),
                'url' => 'https://supalytic.com/product/' . $product_id . '/view',
                'date' => date('Y-m-d H:i:s'),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function process(Request $request)
    {
        $limit = $request->limit;

        return ProductView::with('product')
            ->whereHas('product', function ($query) {
                $query->whereNotNull('url');
            })
            ->whereNull('reviews')
            ->groupBy('product_id')
            ->inRandomOrder()
            ->take($limit)
            ->get();
    }

    public function get(Request $request)
    {
        $id    = $request->id;
        $stars = $request->stars;

        $reviews = ($stars) ? Review::where('product_id', $id)->where('stars', $stars) : Review::where('product_id', $id);
        $reviews = $reviews->orderBy('review_date', 'desc')->get();

        if ($reviews->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No reviews for this product'
            ]);
        }

        $total_reviews = $reviews->count();

        // calculate average stars and format to 1 decimal place
        $average_stars = number_format($reviews->avg('stars'), 1);

        // get number of 5 star reviews
        $five_star_count = $reviews->where('stars', 5)->count();
        $five_star_percent = number_format(($five_star_count / $total_reviews) * 100, 0);

        // get number of 4 star reviews
        $four_star_count = $reviews->where('stars', 4)->count();
        $four_star_percent = number_format(($four_star_count / $total_reviews) * 100, 0);

        // get number of 3 star reviews
        $three_star_count = $reviews->where('stars', 3)->count();
        $three_star_percent = number_format(($three_star_count / $total_reviews) * 100, 0);

        // get number of 2 star reviews
        $two_star_count = $reviews->where('stars', 2)->count();
        $two_star_percent = number_format(($two_star_count / $total_reviews) * 100, 0);

        // get number of 1 star reviews
        $one_star_count = $reviews->where('stars', 1)->count();
        $one_star_percent = number_format(($one_star_count / $total_reviews) * 100, 0);

        $response = [
            'success' => true,
            'total' => $total_reviews,
            'average' => $average_stars,
            'five_star' => [
                'count' => $five_star_count,
                'percent' => $five_star_percent,
            ],
            'four_star' => [
                'count' => $four_star_count,
                'percent' => $four_star_percent,
            ],
            'three_star' => [
                'count' => $three_star_count,
                'percent' => $three_star_percent,
            ],
            'two_star' => [
                'count' => $two_star_count,
                'percent' => $two_star_percent,
            ],
            'one_star' => [
                'count' => $one_star_count,
                'percent' => $one_star_percent,
            ],
            'data' => $reviews,
        ];

        return response()->json($response);
    }
}
