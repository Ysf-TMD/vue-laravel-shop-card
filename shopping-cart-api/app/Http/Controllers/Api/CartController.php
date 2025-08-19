<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart;
        if (!$cart) {
            return response()->json([
                "items" => [],
                "total" => 0,
                "items_count" => 0
            ]);
        }
        $cart->load(["cartItems.product"]);
        return response()->json([
            "items" => $cart->cartItems->map(function ($item) {
                return [
                    "id" => $item->id,
                    "product" => $item->product,
                    "quantity" => $item->quantity,
                    "price" => $item->product->price,
                    "subtotal" => $item->subtotal,
                ];
            }),
            "total" => $cart->total,
            "items_count" => $cart->items_count,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            "product_id" => "required|exists:products,id",
            "quantity" => "required|integer|min:1",
        ]);
        $product = Product::findOrFail($request->product_id);
        if (!$product->is_active || $product->stock_quantity < $request->quantity)
        {
            return response->json(["message" => "Product not available"], 400);
        }
        $cart = $request->user()->getOrCreateCart();
        $cartItem = $cart-cartItems->where("product_id",$product->id)->first();
        if($cartItem)
        {
            $newQuantity = $cartItem->quantity + $request["quantity"];
            if($newQuantity > $product->stock_quantity)
            {
                return response()->json(["message" => "Not enough stock"], 400);
            }
            $cartItem->update(["quantity" => $newQuantity]);
        }else{
            $cart->cartItems()->create([
                "product_id" => $product->id,
                "quantity"=>$request["quantity"],
                "price"=>$product->price,
            ]);

        }
        return response()->json([
            "message" => "Item added to cart",
        ]);

    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        $cart = $request->user()->cart;
        $cartItem = $cart->cartItems()->findOrFail($itemId);
        if ($request->quantity > $cartItem->product->stock_quantity) {
            return response()->json(['message' => 'Not enough stock'], 400);
        }
        $cartItem->update(['quantity' => $request->quantity]);
        return response()->json(['message' => 'Cart updated']);
    }

    public function remove(Request $request, $itemId)
    {
        $cart = $request->user()->cart;
        $cartItem = $cart->cartItems()->findOrFail($itemId);
        $cartItem->delete();
        return response()->json(['message' => 'Item removed from cart']);
    }
    public function clear(Request $request)
    {
        $cart = $request->user()->cart;
        if ($cart) {
            $cart->cartItems()->delete();
        }
        return response()->json(['message' => 'Cart cleared']);
    }
}
