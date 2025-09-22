<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InsertCountryRequest;
use App\Http\Requests\Admin\UpdateCountryRequest;
use App\Models\Admin\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function DeleteCountry($id){
        $country=Country::findOrFail($id);
        if($country->delete()){
            return redirect()->back()->with('success', 'Delete thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Delete thất bại!']);
        }
    }  
    public function UpdateCountry(UpdateCountryRequest $request,$id){
        $country=Country::findOrFail($id);
        $data=$request->all();
        if($country->update($data)){
            return redirect()->route('admin.country')->with('success', 'Update thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Update thất bại!']);
        }
    }
    public function ViewUpdateCountry($id){
        $country=Country::findOrFail($id);
        return view('admin.country.updatecountry',compact('country'));
    }
    public function InsertCountry(InsertCountryRequest $request){
        $country=new Country();
        $country->name=$request->name;
        if($country->save()){
            return redirect()->route('admin.country')->with('success', 'Thêm dữ liệu thành công!');
        }
        else{
            return redirect()->back()->withErrors(['Thêm dữ liệu thất bại!']);
        }
    }
    public function AddCountry(){
        return view('admin.country.addcountry');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=Country::all();
        return view('admin.country.country',compact('data'));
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
