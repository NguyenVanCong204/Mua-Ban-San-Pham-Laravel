<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Admin\Brands;
use App\Models\Admin\Categorys;
use App\Models\Member\Products;
use Composer\XdebugHandler\Status;
use Illuminate\Http\Request;

class HomeProductController extends Controller
{
    public function Qualty_down(Request $request){
        $carts=session('cart',[]);
        $product_id=$request->id;
        $newQty=0;
        $total=0;
        $totalAll=0;
        foreach($carts as &$cart){
            if($cart['id']==$product_id){
                $cart['qty']-=1;
                $newQty=$cart['qty'];
                $total=$newQty*$cart['price'];
                break;
            }
        }
        foreach($carts as &$cart){
            $totalAll+=$cart['qty']*$cart['price'];
        }
        session(['cart'=>$carts]);
        return response()->json([
            'success'=>true,
            'qty'=>$newQty,
            'total'=>$total,
            'totalAll'=>$totalAll
        ]);
    }
    public function Qualty_up(Request $request){
        $carts=session('cart',[]);
        $product_id=$request->id;
        $newQty=0;
        $total=0;
        $totalAll=0;
        foreach($carts as &$cart){
            if($cart['id']==$product_id){
                $cart['qty']+=1;
                $newQty=$cart['qty'];
                $total=$newQty*$cart['price'];
                break;
            }
        }
        foreach($carts as &$cart){
            $totalAll+=$cart['qty']*$cart['price'];
        }
        session(['cart'=>$carts]);
        return response()->json([
            'success'=>true,
            'qty'=>$newQty,
            'total'=>$total,
            'totalAll'=>$totalAll
        ]);
    }
    public function ViewCart(){
        $carts=session('cart',[]);
        foreach($carts as $key => $cart){
            $carts[$key]['img']=json_decode($cart['img'],true);
        }
        return view('frontend.cart.cart',compact('carts'));
    }
    public function AddToCart(Request $request){
        $id=$request->id;
        $product=Products::findOrFail($id);
        $cart = session()->get('cart', []);
        $check=true;
        $mang_con=[
            'id'=>$product->id,
            'name'=>$product->name,
            'price'=>$product->price,
            'img'=>$product->avatar,
            'qty'=>1
        ];
        if($cart) {
            foreach($cart as &$row){
                if($row['id']==$id){
                    $row['qty']+=1;
                    $check=false;
                    break;
                }
            }
        }
        unset($row);
        if($check){
            $cart[] = $mang_con;
        }
        session()->put('cart', $cart);
        return response()->json([
            'success' => 'true',
            'tong' => count($cart)
        ]);
    }
    public function ProductDetail($id){
        $product=Products::with('brand')->findOrFail($id);
        $getArrImage = json_decode($product->avatar, true);
        return view('frontend.product.product-details',compact('product','getArrImage'));
    }
    public function searchPrice(Request $request){
        $products=Products::query();
        $products->whereBetween('price',[$request->min,$request->max]);
        $products=$products->paginate(6);
        foreach ($products as $product) {
            $product->setAttribute('getArrImage', json_decode($product->avatar, true));
        }
        return response()->json([
            'success' => true,
            'products'=>$products,
        ]);
    }
    public function searchAdvance(Request $request){
        $products=Products::query();
        if($request->filled('name')){
            $products->where('name','like','%'.$request->name.'%');
        }
        if($request->filled('category')){
            $products->where('category_id',$request->category);
        }
        if($request->filled('brand')){
            $products->where('brand_id',$request->brand);
        }
        if($request->filled('status')){
            $products->where('status',$request->status);
        }
        if($request->filled('price')){
            if($request->price==1){
                $products->whereBetween('price',[0,20000]);
            }
            else if($request->price==2){
                $products->whereBetween('price',[20000,100000]);
            }
            else if($request->price==3){
                $products->whereBetween('price',[100000,200000]);
            }
        }
        $products=$products->paginate(6);
        foreach ($products as $product) {
            $product->setAttribute('getArrImage', json_decode($product->avatar, true));
        }
        return view('frontend.index.index',compact('products'));
    }
    
    public function searchName(Request $request){
        $name=$request->name;
        $products=Products::where('name','like',"%{$name}%")->paginate(6);
        foreach ($products as $product) {
            $product->getArrImage = json_decode($product->avatar, true);
        }
        return view('frontend.index.index',compact('products'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products=Products::orderBy('created_at','desc')->paginate(6);
        foreach ($products as $product) {
            $product->getArrImage = json_decode($product->avatar, true);
        }
        return view('frontend.index.index',compact('products'));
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
