<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InsertBlogsRequest;
use App\Http\Requests\Admin\UpdateBlogsRequest;
use App\Models\Admin\Blogs as AdminBlogs;
use Illuminate\Http\Request;

class BlogsController extends Controller
{
    public function DeleteBlogs($id){
        $blog=AdminBlogs::findOrFail($id);
        if($blog->delete()){
            return redirect()->back()->with('success', 'Delete thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Delete thất bại!']);
        }
    }
    public function UpdateBlogs(UpdateBlogsRequest $request,$id){
        $blog=AdminBlogs::findOrFail($id);
        $data=$request->all();
        $file=$request->image;
        if(!empty($file)){
            $data['image']=$file->getClientOriginalName();
        }
        if($blog->update($data)){
            if (!empty($file)) {
                $file->move(public_path('admin/uploads'), $file->getClientOriginalName());
            }
            return redirect()->route('admin.blog')->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
    }   
    public function ViewUpdateBlogs($id){
        $blog=AdminBlogs::findOrFail($id);
        return view('admin.blogs.updateblog',compact('blog'));
    }
    public function InsertBLog(InsertBlogsRequest $request){
        $blog=new AdminBlogs();
        $blog->title=$request->title;
        $blog->description=$request->description;
        $blog->content=$request->content;
        $file=$request->image;
        if(!empty($file)){
            $blog->image=$file->getClientOriginalName();
        }
        if($blog->save()){
            if (!empty($file)) {
                $file->move(public_path('admin/uploads'), $file->getClientOriginalName());
            }
            return redirect()->route('admin.blog')->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
        
    }
    public function AddBlog(){
        return view('admin.blogs.createblog');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $blogs=AdminBlogs::all();
        return view('admin.blogs.bloglist',compact('blogs'));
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
     * @param  \App\Models\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function show(AdminBlogs $blogs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function edit(AdminBlogs $blogs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AdminBlogs $blogs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Blogs  $blogs
     * @return \Illuminate\Http\Response
     */
    public function destroy(AdminBlogs $blogs)
    {
        //
    }
}
