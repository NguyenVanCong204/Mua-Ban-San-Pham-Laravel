<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUpdateUserRequest;
use App\Models\Admin\Country;
use App\Models\User;
use Illuminate\Http\Request;

class ListUserController extends Controller
{
    public function DeleteUser($id){
        $user=User::findOrFail($id);
        if($user->delete()){
            return redirect()->route('admin.listuser')->with('success', 'Xóa thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Delete profile error']);
        }
    }
    public function UpdateUser(AdminUpdateUserRequest $request,$id){
        $user=User::findOrFail($id);
        $data=$request->all();
        $file=$request->avatar;
        if(!empty($file)){
            $data['avatar']=$file->getClientOriginalName();
        }
        $data['avatar']=$user->avatar;
        if($user->update($data)){
            if (!empty($file)) {
                $file->move(public_path('admin/uploads'), $file->getClientOriginalName());
            }
            return redirect()->route('admin.listuser')->with('success', 'Cập nhật thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Update profile error']);
        }
    }
    public function ViewUpdateUser($id){
        $user=User::findOrFail($id);
        $country=Country::all();
        return view('admin.listUser.updateUser',compact('user','country'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users=User::all();
        return view('admin.listUser.listuser',compact('users'));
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
