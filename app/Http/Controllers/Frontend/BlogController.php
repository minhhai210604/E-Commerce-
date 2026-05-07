<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;
use App\Models\Rating;
use App\Models\Comment;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Blog::paginate(3);
        return view('frontend.blog.blog',compact('data'));
    }
    public function detail($id){
        $data=Blog::where('id',$id)->first()->toArray();
        // dd($data);
        return view('frontend.blog.blog-detail',compact('data'));
    }
    public function show($id){
        $data=Blog::find($id);

        //phan trang
        $prev=Blog::where('id','<',$id)->orderBy('id','desc')->first();
        $next=Blog::where('id','>',$id)->orderBy('id','asc')->first();

        //rate
        $tbc_rate=Rating::where('id_blog',$id)->avg('rate');
        $rate=round($tbc_rate);

        $rating=Rating::where('id_blog',$id)->where('id_user',Auth::id())->first();
        $user_rate=0;
        if($rating){
            $user_rate=$rating->rate;
        }

        //comment
        $comment=Comment::where('id_blog',$id)->where('level',0)->get();
        $comment_child=Comment::where('id_blog',$id)->where('level','>',0)->get();

        return view('frontend.blog.blog-detail',compact('data','prev','next','tbc_rate','rate','user_rate','comment','comment_child'));
    }
    public function rate(Request $request){
        $rate=$request->rate;
        $id_blog=$request->id_blog;
        $id_user=Auth::id();

        $check=Rating::where('id_user',$id_user)->where('id_blog',$id_blog)->first();
        if($check){
            return response()->json([
                'message'=>'Ban danh gia roi'
            ]);
        }

        Rating::create([
            'id_user'=>$id_user,
            'id_blog'=>$id_blog,
            'rate'=>$rate
        ]);
        return response()->json(['message' => 'Đánh giá thành công']);
    }

    public function comment(Request $request){
        $cmt=$request->cmt;
        $id_blog=$request->id_blog;
        $user=Auth::user();
        $comment=Comment::create([
            'cmt'=>$cmt,
            'id_blog'=>$id_blog,
            'id_user'=>$user->id,
            'avatar_user'=>$user->avatar,
            'name_user'=>$user->name,
            'level'=>$request->level ?? 0
        ]);
        if($comment){
            return response()->json($comment);
        }else{
            return response()->json(['message'=>'cmt that bai'], 500);
        }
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
    // public function show(string $id)
    // {
    //     //
    // }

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
