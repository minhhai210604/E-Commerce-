<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('frontend.layouts.app');
    }

    public function home(){
        $product = Product::orderBy('created_at','desc')->take(6)->get();
        return view('frontend.member.home',compact('product'));
    }
}
