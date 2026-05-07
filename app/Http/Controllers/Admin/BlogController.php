<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Http\Requests\AddBlogRequest;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Blog::all();
        return view('admin.blog.list_blog',compact('data'));
    }

    public function add(){
        return view('admin.blog.add_blog');
    }
    public function insert(AddBlogRequest $request){
        $data=$request->all();
        $file=$request->image;
        if(!empty($file)){
            $data['image']=$file->getClientOriginalName();
        }
        if(Blog::create($data)){
            if(!empty($file)){
                $file->move(public_path('upload/blog'),$file->getClientOriginalName());
            }
            return redirect('admin/list_blog')->with('success', 'Them thanh cong');
        }else{
            return redirect()->with('Them that bai');
        }
    }
    public function edit($id){
        $data=Blog::where('id',$id)->first();
        return view('admin.blog.edit_blog',compact('data'));
    }
    public function update(AddBlogRequest $request,$id){
        $blog=Blog::findOrFail($id);
        $data=$request->all();
        $file=$request->image;
        if(!empty($file)){
            $fileName = time().'_'.$file->getClientOriginalName();
            $data['image'] = $fileName;
        }
        if($blog->update($data)){
            if(!empty($file)){
                $file->move(public_path('upload/blog'),$fileName->getClientOriginalName());
            }
            return redirect('admin/list_blog')->with('success','cap nhat thanh cong');
        }else{
            return redirect()->back()->with('error','cap nhat that bai');
        }
    }
    public function delete($id){
        $data=Blog::where('id',$id)->delete();
        return redirect('admin/list_blog')->with('success','Xóa thành công');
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
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
