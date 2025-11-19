<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Product;
use App\Helpers\Helpers;
use App\Models\BuyClick;
use App\Classes\ImageClass;
use App\Mail\ApprovedEmail;
use App\Mail\RejectedEmail;
use App\Models\OrderProduct;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Mail\ReviewConfirmation;
use App\Models\SubCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ProductsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $account = $user->account;

        $tab = request()->query('tab') ?? 'approved';

        $products = ($account == 'Admin') ?
            Product::whereNull('url')->count() :
            Product::where('seller_id', $user->id)->count();

        return view('pages.admin-products', compact('user', 'products', 'tab'));
    }

    public function confirmation($id)
    {
        $data = Product::with('images')->where('id', $id)->first();

        $image = count($data->images) > 0 ? $data->images[0]->url : '/images/image-not-found.svg';

        $product = [
            'id'    => $data->id,
            'name'  => $data->name,
            'image' => $image
        ];

        $product = json_encode($product);

        return view('pages.product-confirmation', compact('product'));
    }

    public function edit($product_id)
    {
        $user = Auth::user();

        $user_id = $user->id;

        $account = $user->account;

        $product = Product::find($product_id);

        $seller_id = $product->seller_id;

        if ($account != 'Admin' && $seller_id != $user_id) {
            return view('pages.error', ['message' => 'You are not authorized to view this page']);
        }

        return view('pages.edit-product', compact('product_id'));
    }

    public function buy_clicks(Request $request)
    {
        $type = $request->type ?? null;

        return ($type == 'list') ? $this->buyClicksList() : $this->buyClicksGroup();
    }

    public function buyClicksList()
    {
        return BuyClick::orderBy('id', 'desc')
            ->with(['product' => function ($query) {
                $query->withTrashed();
            }])
            ->take(100)
            ->get();
    }

    public function buyClicksGroup()
    {
        $clicks = BuyClick::select('product_id')
            ->addSelect(DB::raw('COUNT(*) AS total_clicks'))
            ->addSelect(DB::raw('COUNT(DISTINCT ip) AS unique_clicks'))
            ->groupBy('product_id')
            ->orderByDesc('total_clicks')
            ->orderByDesc('unique_clicks')
            ->get();

        $clicks->load(['product' => function ($query) {
            $query->withTrashed();
        }]);

        return $clicks;
    }

    public function list(Request $request)
    {
        $user = Auth::user();
        $account = $user->account;
        $data = $request->all();
        $status = $data['status'];
        $limit  = 400;

        $products = Product::with('images')->with('subCategory')->whereNull('url');

        $products = ($account == 'Admin') ? $products : $products->where('seller_id', $user->id);

        switch ($status) {
            case 1:
                $products = $products->where('status', 'Approved');
                break;
            case 2:
                $products = $products->where('status', 'In Review');
                break;
            case 3:
                $products = $products->where('status', 'Rejected');
                break;
            case 4:
                $products = $products->where('status', 'Inactive');
                break;
        }

        $total = $products->count();
        $products = $products->orderBy('created_at', 'desc')->take($limit)->get();

        return response()->json([
            'products' => $products,
            'total' => $total
        ]);
    }

    public function get($product_id)
    {
        $product = Product::find($product_id);

        $subCategory = $product->subCategory;

        $images = $product->images->map(function ($image) {
            return $image->url;
        });

        $product = [
            'id'          => $product->id,
            'name'        => $product->name,
            'price'       => $product->price,
            'stock'       => $product->stock,
            'description' => $product->description,
            'status'      => $product->status,
            'reason'      => $product->reason,
            'images'      => $images,
            'length_cm'   => $product->length_cm,
            'width_cm'    => $product->width_cm,
            'height_cm'   => $product->height_cm,
            'sub_category' => [
                'id' => $subCategory->id,
                'name' => $subCategory->name
            ]
        ];

        return $product;
    }

    public function new()
    {
        return view('pages.new-product');
    }

    public function sub_categories()
    {
        return SubCategory::orderBy('name')->get(['id', 'name']);
    }

    public function content_image(Request $request)
    {
        try {

            $file = $request->file('file');

            $url = ImageClass::uploadOnly('content', $file);

            return response()->json([
                'success' => true,
                'location' => $url
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function upload_image(Request $request)
    {
        try {

            $file = $request->file('file');

            $url = ImageClass::uploadOnly('products', $file);

            return response()->json([
                'success' => true,
                'url' => $url
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function review(Request $request)
    {
        try {

            $data = $request->all();
            $product_id = $data['product_id'];
            $reason = $data['reason'];
            $status = $data['status'];

            $product = Product::where('id', $product_id)->first();
            $product->status = $status;
            $product->reason = $reason;
            $product->save();

            if ($status == 'Approved') $this->sendApproved($product);
            else $this->sendRejected($product, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Product ' . strtolower($status)
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function update_category(Request $request)
    {
        try {

            $product = $request->product;

            $productId = $product['id'];

            $subCategoryId = $product['sub_category']['id'];

            $categoryId = SubCategory::where('id', $subCategoryId)->first()->category_id;
            
            Product::where('id', $product['id'])->update([
                'category_id' => $categoryId,
                'sub_category_id' => $subCategoryId,
                'manual_category' => 'yes'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category updated',
                'product_id' => $productId,
                'category_id' => $categoryId,
                'sub_category_id' => $subCategoryId,
            ]);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function delete(Request $request)
    {
        try {

            $data = $request->all();
            $product_id = $data['product_id'];

            $orders = OrderProduct::where('product_id', $product_id)->first();

            if ($orders) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product has orders so cannot be deleted'
                ]);
            }

            $product = Product::where('id', $product_id)->first();

            // delete images
            $product->images()->delete();

            // change status
            $product->status = 'Deleted';
            $product->save();

            // delete product
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function update_status(Request $request)
    {
        try {

            $data = $request->all();
            $product_id = $data['product_id'];
            $status = $data['status'];

            Product::where('id', $product_id)->update(['status' => $status]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function remove_image(Request $request)
    {
        try {

            $data = $request->all();
            $product_id = $data['product_id'];
            $url = $data['url'];

            ProductImage::where('product_id', $product_id)->where('url', $url)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image removed'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function save(Request $request)
    {
        try {

            $data = $request->product;

            $product_id = $data['id'] ?? null;
            $name = $data['name'];
            $price = $data['price'];
            $stock = $data['stock'];
            $length_cm = $data['length_cm'] ?? null;
            $width_cm = $data['width_cm'] ?? null;
            $height_cm = $data['height_cm'] ?? null;
            $weight_kg = $data['weight_kg'] ?? null;
            $description = $data['description'];
            $images = $data['images'];
            $seller_id = Auth::id();
            $inReview = 'In Review';
            $rejected = 'Rejected';
            $sendReviewEmail = false;
            $subCategory = ProductController::getSubCategory($name);

            $product = $product_id ? Product::find($product_id) : new Product;

            $product->name = $name;

            // only update category if product has no url and manual category is not set
            if (!$product->url && !$product->manual_category) {
                $product->category_id = $subCategory->category_id;
                $product->sub_category_id = $subCategory->id;
            }

            // only update price if product has no url
            if (!$product->url) {
                $product->price = $price;
            }

            $product->stock = $stock;
            $product->description = $description;
            if ($length_cm) $product->length_cm = $length_cm;
            if ($width_cm) $product->width_cm = $width_cm;
            if ($height_cm) $product->height_cm = $height_cm;
            if ($weight_kg) $product->weight_kg = $weight_kg;

            if (!$product_id) {
                // new product
                $product->seller_id = $seller_id;
                $product->status = $inReview;
                $product->views = 0;
                $sendReviewEmail = true;
            } elseif ($product->status == $rejected) {
                // rejected product
                $product->status = $inReview;
                $product->reason = null;
                $sendReviewEmail = true;
            }

            $product->save();



            // save images
            foreach ($images as $url) {

                $exists = Helpers::checkImageExists($url);

                // skip if image does not exist
                if (!$exists) continue;

                // save image
                $product->images()->firstOrCreate([
                    'product_id' => $product->id,
                    'url' => $url,
                    'checked' => 1
                ]);
            }

            // send email
            if ($sendReviewEmail) $this->sendReviewEmail($product, $stock);

            // response
            return response()->json([
                'success' => true,
                'product' => $product
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function sendReviewEmail($product, $stock)
    {
        $seller = User::find($product->seller_id);
        Mail::to($seller->email)->send(new ReviewConfirmation($seller, $product, $stock));
    }

    public function sendApproved($product)
    {
        $seller = User::find($product->seller_id);
        Mail::to($seller->email)->send(new ApprovedEmail($seller, $product));
    }

    public function sendRejected($product, $reason)
    {
        $seller = User::find($product->seller_id);
        Mail::to($seller->email)->send(new RejectedEmail($seller, $product, $reason));
    }
}
