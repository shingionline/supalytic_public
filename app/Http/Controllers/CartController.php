<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartProduct;
use PayFast\PayFastPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        return view('pages.cart');
    }

    public function items()
    {
        $itemsFormatted = [];

        $user = Auth::user();

        if (!$user) { return []; }

        $items = CartProduct::where('user_id', $user->id)->with('product.images')->get();

        if ($items) {
            foreach ($items as $item) {

                if (!$item->product) { continue; }

                $itemsFormatted[] = [
                    'id' => $item->product->id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'product' => $item->product,
                    'images' => $item->product->images,
                ];
            }
        }

        return $itemsFormatted;
    }

    public function item_count()
    {
        $total = 0;

        $user = Auth::user();

        $items = $user ? CartProduct::where('user_id', $user->id)->with('product')->get() : null;

        if ($items) {      
            foreach ($items as $item) {
                if (!$item->product) {
                    continue;
                }
                $total += $item->quantity;
            }
        }

        return $total;
    }

    public function add(Request $request)
    {
        $user = Auth::user();
        $product_id = $request->input('product_id');
        $quantity = $request->input('quantity');

        $stock = Product::find($product_id)->stock;

        $cartProduct = CartProduct::where('user_id', $user->id)->where('product_id', $product_id)->first();

        $inCart = $cartProduct ? $cartProduct->quantity : 0;

        $newQuantity = $inCart + $quantity;

        // check if stock is available
        if ($newQuantity > $stock) {
            return response()->json(
                [
                'success' => false,
                'message' => 'Only ' . $stock . ' in stock'
            ]);
        }

        if ($cartProduct) {
            $cartProduct->quantity += $quantity;
            $cartProduct->save();
        } else {
            $cartProduct = new CartProduct();
            $cartProduct->user_id = $user->id;
            $cartProduct->product_id = $product_id;
            $cartProduct->quantity = $quantity;
            $cartProduct->save();
        }

        return response()->json(
            [
            'success' => true,
            'message' => 'Product added to cart'
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $product_id = $request->input('product_id');
        $quantity = $request->input('quantity');

        $stock = Product::find($product_id)->stock;

        if ($quantity > $stock) {
            return response()->json(
                [
                'success' => false,
                'message' => 'Only ' . $stock . ' in stock'
            ]);
        }

        $cartProduct = CartProduct::where('user_id', $user->id)->where('product_id', $product_id)->first();

        if ($cartProduct) {
            $cartProduct->quantity = $quantity;
            $cartProduct->save();
        }

        return response()->json(
            [
            'success' => true,
            'message' => 'Cart updated'
        ]);
    }

    public function remove(Request $request)
    {
        $user = Auth::user();
        $product_id = $request->input('product_id');

        CartProduct::where('user_id', $user->id)->where('product_id', $product_id)->delete();
    }

}
