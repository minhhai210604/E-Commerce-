<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class AjaxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function getCartId(Request $request){
        $id=$request->id;

        $data=Product::where('id',$id)->first();
        $cart=session()->get('cart',[]);

        if(isset($cart[$id])){
            $cart[$id]['qty']+=1;
        }else{
            $data['qty']=1;
            $cart[$id]=$data;
        }
        session()->put('cart',$cart);

        $totalQty=0;
        foreach($cart as $item){
            $totalQty+=$item['qty'];
        }
        return response()->json([
            'status' => true,
            'totalQty' => $totalQty
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
