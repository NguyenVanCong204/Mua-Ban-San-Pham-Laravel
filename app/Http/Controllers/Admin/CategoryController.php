<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InsertcategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Admin\Categorys;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function DeleteCategory($id){
        $category=Categorys::findOrFail($id);
        if($category->delete()){
            return redirect()->route('admin.category')->with('success', 'Xóa dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Xóa dữ liệu thất bại!']);
        }
    }
    public function UpdateCategory(UpdateCategoryRequest $request,$id){
        $category=Categorys::findOrFail($id);
        $data=$request->all();
        if($category->update($data)){
            return redirect()->route('admin.category')->with('success', 'Update dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Update dữ liệu thất bại!']);
        }
    }
    public function ViewUpdateCategory($id){
        $category=Categorys::findOrFail($id);
        return view('Admin.category.updatecategory',compact('category'));
    }
    public function AddCategory(InsertcategoryRequest $request){
        $category=Categorys::create([
            'name'=>$request->name
        ]);
        if($category){
            return redirect()->route('admin.category')->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
    }
    public function ViewAddCategory(){
        return view('Admin.category.addcategory');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $category=Categorys::all();
        return view('Admin.category.category',compact('category'));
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
     * @param  \App\Models\Admin\Categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function show(Categorys $categorys)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function edit(Categorys $categorys)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\Categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Categorys $categorys)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function destroy(Categorys $categorys)
    {
        //
    }
}
