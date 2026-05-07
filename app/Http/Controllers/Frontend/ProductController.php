<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;



class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function show($id){
        $data=Product::with('brand')->findOrFail($id);
        return view('frontend.member.product-detail',compact('data'));
    }

    public function searchProduct(Request $request){
        $name=$request->search;
        $data=Product::where('name','LIKE','%' .$name. '%')->get();

        return view('frontend.member.search',compact('data'));
    }


    public function viewSearchAdvance(){
        $categories=Category::all();
        $brand=Brand::all();
        $product=[];
        return view('frontend.member.search-advance',compact('product','categories','brand'));
    }
    public function searchAdvance(Request $request){
        $product=Product::query();
        if(!$request->name && !$request->price && !$request->category && !$request->brand && !$request->is_sale===null){
            $product=Product::all();
        }else{
            if($request->name){
                $product->where('name','LIKE','%' .$request->name. '%');
            }
            if($request->price){
                $price=explode('-',$request->price);
                if(count($price) == 2){
                $product->whereBetween('price', [$price[0], $price[1]]);
            }
            }
            if($request->category){
                $product->where('category_id',$request->category);
            }
            if($request->brand){
                $product->where('brand_id',$request->brand);
            }
            if($request->is_sale !==null && $request->is_sale!==''){
                $product->where('is_sale',$request->is_sale);
            }
            $product = $product->get();
        }
        $categories = Category::all();
        $brand = Brand::all();
        return view('frontend.member.search-advance', compact('product','categories','brand'));
    }
    public function searchPriceRange(Request $request){
        $min=$request->minPrice;
        $max=$request->maxPrice;

        $products = Product::whereBetween('price', [$min,$max])->get();
        return response()->json(['status' => true,'products' => $products]);
    }
}