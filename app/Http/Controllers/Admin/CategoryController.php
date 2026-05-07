<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\AddCategoryRequest;

class CategoryController extends Controller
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
        $data=Category::all();
        return view('admin.category.category',compact('data'));
    }
    public function add(){
        return view('admin.category.add-category');
    }
    public function insert(AddCategoryRequest $request){
        $data=$request->all();
        if(Category::create($data)){
            return redirect('admin/category')->with('success', 'Them category thanh cong');;
        }else{
            return redirect()->back()->with('Them khong thanh cong');
        }
    }
    public function delete($id){
        $data=Category::where('id',$id)->delete();
        return redirect('admin/category');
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
