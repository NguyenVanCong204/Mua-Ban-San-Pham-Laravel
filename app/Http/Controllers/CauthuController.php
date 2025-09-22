<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cauthu;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\InsertCauthuRequest;

class CauthuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    // public function DeleteCauThu($id){
    //     DB::table("cauthu")->where('id',$id)->delete();
    //     return back()->with('success', 'Xóa cầu thủ thành công!');
    // }

    // public function EditCauthu(Request $request,$id){
    //     DB::table("cauthu")->where('id',$id)->update([
    //         'ten_cau_thu' => $request->ten,
    //         'tuoi' => $request->tuoi,
    //         'quoc_tich' => $request->quoctich,
    //         'vi_tri' => $request->vitri,
    //         'luong' => $request->luong
    //     ]);
    //     return redirect()->route('cauthu.listcauthu')->with('success', 'Cập nhật thành công!');
    // }

    // public function listFirtCauthu($id){
    //     $data=DB::table("cauthu")->where('id',$id)->first();
    //     return view("cauthu/editcauthu",compact('data'));
    // }

    // public function listCauthu(Request $request){
    //     $data=DB::table("cauthu")->get()->toArray();
    //     return view("cauthu/listcauthu",compact('data'));
    // }

    // public function insertData(Request $request)
    // {
    //     DB::table("cauthu")->insert([
    //         "ten_cau_thu"=>$request->ten,
    //         "tuoi"=>$request->tuoi,
    //         "quoc_tich"=>$request->quoctich,
    //         "vi_tri"=>$request->vitri,
    //         "luong"=>$request->luong
    //     ]);
    //     return back()->with('success', 'Thêm dữ liệu thành công!'); //trả về trag trc và lưu session
    // }
    public function DeleteCauThu($id){
        Cauthu::where('id',$id)->delete();
        return back()->with('success', 'Xóa cầu thủ thành công!');
    }
    
    public function EditCauthu(Request $request,$id){
        $cauthu=Cauthu::find($id);
        $cauthu->ten_cau_thu=$request->ten;
        $cauthu->tuoi=$request->tuoi;
        $cauthu->quoc_tich=$request->quoctich;
        $cauthu->vi_tri=$request->vitri;
        $cauthu->luong=$request->luong;
        $cauthu->save();

        return redirect()->route('cauthu.listcauthu')->with('success', 'Cập nhật thành công!');
    }
    
    public function listFirtCauthu($id){
        $data=Cauthu::where('id',$id)->first();
        return view("cauthu/editcauthu",compact('data'));
    }
    
    public function listCauthu(){
        $data=Cauthu::all();
        return view("cauthu/listcauthu",compact('data'));
    }
    
    public function insertData(InsertCauthuRequest $request)
    {
        // $this->validate($request,
        //     [
        //         'ten'=>'required|string|max:255',
        //         'tuoi'=>'required|integer|min:16|max:45',
        //         'quoctich'=>'required|string|max:100',
        //         'vitri'=>'required|string|max:50',
        //         'luong'=>'required|numeric|min:1000',
        //     ],
        //     [
        //         'required'=>':attribute không được để trống',
        //         'string'=>':attribute phải là chuỗi ký tự',
        //         'min'=>':attribute không được nhỏ hơn :min',
        //         'max'=>':attribute không được lớn hơn :max',
        //         'integer'=>':attribute phải là số nguyên',
        //         'numeric'=>':attribute phải là số',
        //     ],
        //     [
        //         'ten'      => 'Tên cầu thủ',
        //         'tuoi'     => 'Tuổi',
        //         'quoctich' => 'Quốc tịch',
        //         'vitri'    => 'Vị trí',
        //         'luong'    => 'Lương',
        //     ]
        //     );

        

        // $validate=Validator::make(
        //     $request->all(),
        //     [
        //         'ten'=>'required|string|max:255',
        //         'tuoi'=>'required|integer|min:16|max:45',
        //         'quoctich'=>'required|string|max:100',
        //         'vitri'=>'required|string|max:50',
        //         'luong'=>'required|numeric|min:1000',
        //     ],
        //     [
        //         'required'=>':attribute không được để trống',
        //         'string'=>':attribute phải là chuỗi ký tự',
        //         'min'=>':attribute không được nhỏ hơn :min',
        //         'max'=>':attribute không được lớn hơn :max',
        //         'integer'=>':attribute phải là số nguyên',
        //         'numeric'=>':attribute phải là số',
        //     ],
        //     [
        //         'ten'      => 'Tên cầu thủ',
        //         'tuoi'     => 'Tuổi',
        //         'quoctich' => 'Quốc tịch',
        //         'vitri'    => 'Vị trí',
        //         'luong'    => 'Lương',
        //     ]
        // );
        // if($validate->fails()){
        //     return back()->withErrors($validate);
        // }


        $cauthu=new Cauthu();
        $cauthu->ten_cau_thu=$request->ten;
        $cauthu->tuoi=$request->tuoi;
        $cauthu->quoc_tich=$request->quoctich;
        $cauthu->vi_tri=$request->vitri;
        $cauthu->luong=$request->luong;
        $cauthu->save();

        return back()->with('success', 'Thêm dữ liệu thành công!'); //trả về trag trc và lưu session
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view("cauthu/cauthu");   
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
