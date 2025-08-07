<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    //
    public function index()
    {
        // Logic to fetch and display home page content
        $products = Product::with('images', 'reviews')->latest()->take(10)->get();
        return view('home', compact('products'));
       
    }

}
