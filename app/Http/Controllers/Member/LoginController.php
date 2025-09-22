<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\LoginRequest;
use App\Mail\MailForgotPass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function ResetPassword(Request $request){
        $email = $request->email;
        $user=User::where('email',$email)->first();
        if(!$user){
            return redirect()->back()->withErrors('Email không tồn tại');
        }
        $data['password'] = bcrypt($request->pass);
        if($user->update($data)){
            return redirect('/member/login')->with('success', 'Mật khẩu đã được thay đổi thành công!');
        }
        else{
            return redirect()->back()->withErrors('Có lỗi xảy ra !');
        }
    }
    public function ResetPasswordView(){
        return view('frontend.login.resetpassword');
    }
    public function SendForgotPass(Request $request){
        $user=User::where('email',$request->email)->first();
        if(!$user){
            return redirect()->back()->withErrors('Email không tồn tại');
        }
        $data = [
            'subject' => 'Lấy lại Password ',
            'email'   => $user->email,
            ];

        Mail::to($user->email)->send(new MailForgotPass($data));
        return redirect()->back()->with('success', 'Gửi mail yêu cầu thành công!');
    }
    public function ForgotPass(){
        return view('frontend.login.forgot-password');
    }
    public function Login(LoginRequest $request){
        $login = [
            'email'    => $request->email,
            'password' => $request->password,
            'level'    => 0
        ];
        if (Auth::attempt($login)) {
            return redirect('/member/index')->with('success', 'Login thành công!');
        } else {
            return redirect()->back()->withErrors('Email hoặc mật khẩu không đúng.');
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('frontend.login.login');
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
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //
    }
}
