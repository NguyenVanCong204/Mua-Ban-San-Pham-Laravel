<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Admin\Brands;
use App\Models\Admin\Categorys;
use App\Models\Member\Products;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    public function SearchName(Request $request){
        $name=$request->name;
        $user=User::where('name',$name)->first();
        if($user){
            $products=Products::where('user_id',$user->id)->get();
            if($products){
            foreach ($products as $product) {
                $product->setAttribute('getArrImage', json_decode($product->avatar, true));
            }
            }
            return view('admin.products.listproduct',compact('products'));
        }
        $products = collect();
        return view('admin.products.listproduct',compact('products'));
    }
    public function DeleteProduct($id){
        $user=Products::findOrFail($id);
        if($user->delete()){
            return redirect()->route('admin.listproduct')->with('success', 'Xóa thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Delete profile error']);
        }
    }
    public function UpdateProduct(UpdateProductRequest $request,$id){
        $user=Products::findOrFail($id);
        $dataimg=[];
        if($request->hasFile('avatar')){
            foreach($request->file('avatar') as $xx){
                $name = $xx->getClientOriginalName();
                $dataimg[] = $name;
            }
        }
        $data=$request->all();
        $data['avatar']=json_encode($dataimg);
        if($user->update($data)){
                if($request->hasFile('avatar')){
                    foreach($request->file('avatar') as $xx){
                        $this->SaveImgUploads($xx);
                    }
                }
            return redirect()->route('admin.listproduct')->with('success', 'Cập nhật thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Update profile error']);
        }
    }
    public function ViewUpdateProduct($id){
        $product=Products::findOrFail($id);
        $category=Categorys::all();
        $brand=Brands::all();
        if($product){
                $product->setAttribute('getArrImage', json_decode($product->avatar, true));
        }
        return view('admin.products.updateproduct',compact('product','category','brand'));
    }
    public function SaveImgUploads($xx){
        $iduser=Auth::id();
        $image = Image::make($xx);

        $folder=public_path('frontend/uploads/');
        if(!file_exists($folder)){
            mkdir($folder, 0777, true);
        }

        $name = $xx->getClientOriginalName();
        $name_2 = "hinh50_".$xx->getClientOriginalName();
        $name_3 = "hinh200_".$xx->getClientOriginalName();
 
        $path = $folder.$name;
        $path2 = $folder.$name_2;
        $path3 = $folder.$name_3;

        $image->save($path);
        $image->resize(50, 70)->save($path2);
        $image->resize(200, 300)->save($path3);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products=Products::with(['category', 'brand'])->get();
        if($products){
            foreach ($products as $product) {
                $product->setAttribute('getArrImage', json_decode($product->avatar, true));
            }
        }
        return view('admin.products.listproduct',compact('products'));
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
     * @param  \App\Models\Member\Products  $products
     * @return \Illuminate\Http\Response
     */
    public function show(Products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Member\Products  $products
     * @return \Illuminate\Http\Response
     */
    public function edit(Products $products)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Member\Products  $products
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Products $products)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Member\Products  $products
     * @return \Illuminate\Http\Response
     */
    public function destroy(Products $products)
    {
        //
    }
}
