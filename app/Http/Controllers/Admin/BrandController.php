<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InsertBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use App\Models\Admin\Brands;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function DeleteBrand($id){
        $brand=Brands::findOrFail($id);
        if($brand->delete()){
            return redirect()->route('admin.brand')->with('success', 'Xóa dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Xóa dữ liệu thất bại!']);
        }
    }
    public function UpdateBrand(UpdateBrandRequest $request,$id){
        $brand=Brands::findOrFail($id);
        $data=$request->all();
        if($brand->update($data)){
            return redirect()->route('admin.brand')->with('success', 'Update dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Update dữ liệu thất bại!']);
        }
    }
    public function viewUpdateBrand($id){
        $brand=Brands::findOrFail($id);
        return view('Admin.brand.updatebrand',compact('brand'));
    }
    public function AddBrand(InsertBrandRequest $request){
        $brand=Brands::create([
            'name'=>$request->name
        ]);
        if($brand){
            return redirect()->route('admin.brand')->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
        
    }
    public function viewAddBrand(){
        return view('Admin.brand.addbrand');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brand=Brands::all();
        return view('Admin.brand.brand',compact('brand'));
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
     * @param  \App\Models\Admin\Brands  $brands
     * @return \Illuminate\Http\Response
     */
    public function show(Brands $brands)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Brands  $brands
     * @return \Illuminate\Http\Response
     */
    public function edit(Brands $brands)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\Brands  $brands
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Brands $brands)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Brands  $brands
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brands $brands)
    {
        //
    }
}
