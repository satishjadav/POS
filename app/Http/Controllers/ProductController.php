<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function productList(){
        $product = Product::where('status',1)->get();
        return view('products-pos',compact('product'));
    }
}
