<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\RegisterRequest;
use App\Mail\MailNotify;
use App\Models\Admin\Country;
use App\Models\Member\Historys;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function RegisterOrder(RegisterRequest $request){
        $carts=session('cart',[]);
        if(empty($carts)){
            return redirect()->back()->with('error', 'Giỏ hàng trống!');
        }
        $totalPrice = 0;
        foreach($carts as $cart){
            $totalPrice+=$cart['qty']*$cart['price'];
        }

        $data=$request->all();
        $data['password']=bcrypt($data['password']);
        $data['level']=0;

        $file=$data['avatar'];
        if(!empty($file)){
            $data['avatar']=$file->getClientOriginalName();
        }
        $user=User::create($data);
        if(!empty($user)){
            if (!empty($file)) {
                $file->move(public_path('admin/uploads'), $file->getClientOriginalName());
            }
            Auth::login($user);
            $order = Historys::create([
            'email' => $user->email,
            'phone' => $user->phone ,
            'name'  => $user->name,
            'user_id' => $user->id,
            'price' => $totalPrice+2,
            ]);
                
            $data = [
            'subject' => 'Xác nhận đơn hàng #' . $order->name,
            'carts'   => $carts,
            ];

            Mail::to('coongcoong250604@gmail.com')->send(new MailNotify($data));
            // session()->forget('cart');
            return redirect()->back()->with('success', 'Đăng kí và đặt hàng thành công !');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
    }
    public function Order(){
        $carts=session('cart',[]);
        if(empty($carts)){
            return redirect()->back()->with('error', 'Giỏ hàng trống!');
        }
        $user=Auth::user();
        $totalPrice = 0;
        foreach($carts as $cart){
            $totalPrice+=$cart['qty']*$cart['price'];
        }
        $order =Historys::create([
            'email' => $user->email,
            'phone' => $user->phone ,
            'name'  => $user->name,
            'user_id' => $user->id,
            'price' => $totalPrice+2,
        ]);
        $data = [
            'subject' => 'Xác nhận đơn hàng #' . $order->name,
            'carts'   => $carts,
        ];

        Mail::to('coongcoong250604@gmail.com')->send(new MailNotify($data));
        // session()->forget('cart');
        return redirect()->back()->with('success', 'Đặt hàng thành công !');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $country=Country::all();
        $carts=session('cart',[]);
        foreach($carts as $key => $cart){
            $carts[$key]['img']=json_decode($cart['img'],true);
        }
        return view('frontend.checkout.checkout',compact('carts','country'));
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
