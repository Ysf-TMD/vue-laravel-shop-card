<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where("is_active",true)
        ->where("stock_quantity","<",0)
        ->get();
        return response()->json($products);

    }
    public function store(Request $request)
    {
        if(!$product->is_active)
        {
            return response()->json(["message"=>"Product is not active"], 404);
        }
        return response()->json($product);
    }
}
