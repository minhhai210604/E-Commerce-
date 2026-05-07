<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Http\Requests\AddBrandRequest;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    } 
    public function index()
    {
        $data=Brand::all();
        return view('admin.brand.brand',compact('data'));
    }
    public function add(){
        return view('admin.brand.add-brand');
    }
    public function insert(AddBrandRequest $request){
        $data=$request->all();
        if(Brand::create($data)){
            return redirect('admin/brand')->with('success', 'Them brand thanh cong');;
        }else{
            return redirect()->back()->with('Them khong thanh cong');
        }
    }
    public function delete($id){
        $data=Brand::where('id',$id)->delete();
        return redirect('admin/brand');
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
