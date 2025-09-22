<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\AddProductRequest;
use App\Http\Requests\Member\UpdateProductRequest;
use App\Models\Admin\Brands;
use App\Models\Admin\Categorys;
use App\Models\Member\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    public function DeleteProduct($id){
        $product=Products::findOrFail($id);
        if($product->delete()){
            return redirect()->back()->with('success', 'Xóa product thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Delete product error']);
        }
    }
    public function UpdateProduct(UpdateProductRequest $request,$id){
        $product=Products::findOrFail($id);
        $data=$request->all();
        $dataimgnew=[];
        $user_id=Auth::id();
        if($request->hasFile('avatar')){
            foreach($request->file('avatar') as $xx){
                $name = $xx->getClientOriginalName();
                $dataimgnew[] = $name;
            }
        }
        $dataimgold = json_decode($product->avatar, true);
        $dataimgdelete=$request->dataImgDelete ?? [];
        if(!empty($dataimgdelete)){
            foreach($dataimgdelete as $img){
                if(($key=array_search($img,$dataimgold))!==false){ //kiểm tra img có nằm trong dataimgold
                    unset($dataimgold[$key]);
                }
            }
        }
        $dataimgold = array_values($dataimgold); // reset lại key
        $dataimg=array_merge($dataimgold,$dataimgnew);
        $data['avatar']=json_encode($dataimg);
        if($data['status']==0){
            $data['sale']=0;
        }
        if(count($dataimg)>3){
             return redirect()->back()
            ->withErrors(['avatar' => 'Tối đa chỉ được 3 ảnh cho sản phẩm.'])
            ->withInput();
        }
        else{
            if($product->update($data)){
                if($request->hasFile('avatar')){
                    foreach($request->file('avatar') as $xx){
                        $this->SaveImgUploads($xx);
                    }
                }
                if(!empty($dataimgdelete)){
                    foreach($dataimgdelete as $img){
                            $path  = public_path('frontend/uploads/'. $img);
                            $path2 = public_path('frontend/uploads/hinh50_'. $img);
                            $path3 = public_path('frontend/uploads/hinh200_'. $img);
                            foreach([$path,$path2,$path3] as $p){
                            if(file_exists($p)){
                                unlink($p);
                                }
                            }
                    }
                }
                return redirect()->route('member.myproduct')->with('success', 'Cập nhật thành công!');
            }
            else{
                return redirect()->back()->withErrors(['Update profile error']);
            }
        }
    }
    public function ViewUpdateProduct($id){
        $product=Products::where('id',$id)->first();
        $category=Categorys::all();
        $brand=Brands::all();
        $getArrImage = json_decode($product->avatar, true);
        return view('frontend.product.edit-product',compact('product','category','brand','getArrImage'));
    }
    public function AddProduct(AddProductRequest $request){
        $dataimg = [];
        $user_id=Auth::id();
        if($request->hasfile('avatar'))
        {
            foreach($request->file('avatar') as $xx)
            {
                $name = $xx->getClientOriginalName();
                $dataimg[] = $name;
                $this->SaveImgUploads($xx);
            }
        }
        $data=$request->all();
        $data = $request->except('_token');
        $data['user_id']=$user_id;
        $data['sale'] = $request->sale ?? 0;
        $data['avatar']=json_encode($dataimg);
        $product=Products::create($data);
        if($product){
            return redirect()->route('member.myproduct')->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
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
    public function viewAddProduct(){
        $category=Categorys::all();
        $brand=Brands::all();
        return view('frontend.product.add-product',compact('category','brand'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $id_user=Auth::id();
        $products=Products::where('user_id',$id_user)->get();
        if($products){
            foreach ($products as $product) {
                $product->getArrImage = json_decode($product->avatar, true);
            }
        }
        return view('frontend.product.my-product',compact('products'));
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
