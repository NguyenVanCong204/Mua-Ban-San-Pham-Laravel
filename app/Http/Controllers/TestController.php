<?php

namespace App\Http\Controllers;

use App\Http\Requests\Member\RegisterRequest;
use App\Http\Requests\TestApiRequest;
use App\Models\Admin\Blogs;
use App\Models\Admin\Country;
use App\Models\Member\Products;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public $successStatus = 200;
    public function getCountry(){
        $data=Country::all();
        return response()->json([
            'success'=>'success',
            'country'=>$data,
        ],$this->successStatus);
    }
    public function getProduct(){
        $data=Products::all();
        return response()->json([
            'success'=>'success',
            'product'=>$data
        ],$this->successStatus);
    }
    public function getBlog(){
        $data=Blogs::all();
        return response()->json([
            'success'=>'success',
            'blog'=>$data
        ],$this->successStatus);
    }
    public function register(RegisterRequest $request){
        $data=$request->all();
        $data['level']=0;
        $data['password']=bcrypt($data['password']);
        $file=$data['avatar'];
        if(!empty($file)){
            $data['avatar']=$file->getClientOriginalName();
        }
        $user=User::create($data);
        if(!empty($user)){
            if(!empty($file)){
                $file->move(public_path('admin/uploads'), $file->getClientOriginalName());
            }
            return response()->json([
                'success' => 'success',
                'message' => 'Đăng kí thành công'
            ],$this->successStatus);
        }
        else{
            return response()->json([
                'response' => 'error',
                'errors' => ['errors' => 'Đăng kí không thành công'],
            ],$this->successStatus);
        }
    }
    public function login(TestApiRequest $request){
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' => 0
        ];
        if($this->doLogin($login)){
            $user=Auth::user();
            $token = $user->createToken('authToken')->plainTextToken;
            return response()->json([
                    'success' => 'success',
                    'token' => $token,
                    'user'=>$user

                ], 
                $this->successStatus
            ); 
        }
        else {
            return response()->json([
                    'response' => 'error',
                    'errors' => ['errors' => 'invalid email or password'],
                ],
                $this->successStatus); 
        }

    }
    protected function doLogin($attempt)
    {
        
        if (Auth::attempt($attempt)) {
            return true;
        } else {
            return false;
        }
    }
    public function list(){
        //$data=DB::table("test")->get();//Lấy tất cả
        //$data=DB::table("test")->select('id','name')->get()->toArray();
        // $data=DB::table("test")->select('id','name')->where('name','like','%công%')->get()->toArray();
        //$data=DB::table("test")->select('id','name')->where('name','>','công')->get()->toArray(); //Đk lớn <> :khác
        
        //$data=DB::table("test")->select('id','name')->where('name','công')->orWhere('email','cong@gmail.com')
        //->get()->toArray(); //đk lồng
        // return view('demo',compact('data'));
        $data=User::all();
        return response()->json([
            'response'=>'success',
            'data'=>$data,
        ],$this->successStatus);
    }
    public function insertData()
    {
        DB::table("test")->insert([
            ["name" => "Bài viết 1","email"=>"cong1@gmail.com","password"=>"123", "address" => "da nang"],
            ["name" => "Bài viết 2","email"=>"cong2@gmail.com","password"=>"123", "address" => "da nang"],
            ["name" => "Bài viết 3","email"=>"cong3@gmail.com","password"=>"123", "address" => "da nang"],
            ["name" => "Bài viết 4","email"=>"cong4@gmail.com","password"=>"123", "address" => "da nang"],
        ]);

        return "Thêm dữ liệu thành công!";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
