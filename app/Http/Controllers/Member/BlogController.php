<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\CommentRequest;
use App\Models\Admin\Blogs;
use App\Models\Member\Comments;
use App\Models\Member\Rates;
use Dom\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function comments_level(Request $request){
        $comment=Comments::create([
            'comment'=>$request->message,
            'blog_id'=>$request->blog_id,
            'user_id'=>auth()->id(),
            'avatar'=>auth()->user()->avatar,
            'name'=>auth()->user()->name,
            'level'=>$request->level,
        ]);
        $comment=Comments::where('blog_id',$request->blog_id)->get();
        $countcomment=$comment->count();
        return response()->json([
            'success' => true,
            'avatar'=>auth()->user()->avatar,
            'name'=>auth()->user()->name,
            'comment'=>$request->message,
            'countcomment' =>$countcomment
        ]);
    }
    public function comments(Request $request){
        $comment=Comments::create([
            'comment'=>$request->message,
            'blog_id'=>$request->blog_id,
            'user_id'=>auth()->id(),
            'avatar'=>auth()->user()->avatar,
            'name'=>auth()->user()->name,
            'level'=>0
        ]);
        $comment=Comments::where('blog_id',$request->blog_id)->get();
        $countcomment=$comment->count();
        return response()->json([
            'success' => true,
            'avatar'=>auth()->user()->avatar,
            'name'=>auth()->user()->name,
            'comment'=>$request->message,
            'countcomment' =>$countcomment
        ]);
    }
    public function rateAjax(Request $request){
        // $rate=Rates::updateOrCreate(
        //     ['user_id'=>$request->user_id,'blog_id'=>$request->blog_id],
        //     ['rate'=>$request->rate]
        // );
        $rate=Rates::where('user_id',$request->user_id)->where('blog_id',$request->blog_id)->first();
        if($rate){
            return response()->json([
                'success' => false,
                'message' => 'Bạn đã đánh giá bài viết này rồi.'
            ]);
        }
        else{
            $rate=Rates::create([
                'user_id'=>$request->user_id,
                'blog_id'=>$request->blog_id,
                'rate'=>$request->rate
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã đánh giá bài viết.'
            ]);
        }
        // $avg=Rates::where('blog_id',$request->blog_id)->avg('rate');
        // $avg = round($avg, 1);
        
    }
    public function ListBlog($id){
        $blog=Blogs::findOrFail($id);

        $previous = Blogs::where('id', '<', $id)->orderBy('id', 'desc')->first();
        $next = Blogs::where('id', '>', $id)->orderBy('id', 'asc')->first();

        $avg=Rates::where('blog_id',$id)->avg('rate');
        $avg = round($avg, 1);

        $comment=Comments::where('blog_id',$id)->get();
        $countcomment=$comment->count();

        return view('frontend.blog.blog-detail',compact('blog','previous','next','avg','comment','countcomment'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $blog=Blogs::orderByDesc('id')->paginate(3);
        return view('frontend.blog.blog',compact('blog'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function show(Blogs $blogs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function edit(Blogs $blogs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Blogs $blogs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function destroy(Blogs $blogs)
    {
        //
    }
}
