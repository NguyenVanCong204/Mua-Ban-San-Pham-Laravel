<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\RegisterRequest;
use App\Models\Admin\Country;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function Register(RegisterRequest $request){
        $user= new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=bcrypt($request->password);
        $user->phone=$request->phone;
        $user->address=$request->address;
        $user->id_country=$request->id_country;
        $user->level=0;
        $file=$request->avatar;
        if(!empty($file)){
            $user->avatar=$file->getClientOriginalName();
        }
        if($user->save()){
            if (!empty($file)) {
                $file->move(public_path('admin/uploads'), $file->getClientOriginalName());
            }
            return redirect()->back()->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $country=Country::all();
        return view('frontend.register.register',compact('country'));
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
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function show(User $users)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function edit(User $users)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $users)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $users)
    {
        //
    }
}
