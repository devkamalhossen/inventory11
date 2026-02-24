<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function view(){
        $allData = Warehouse::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.warehouse.view_warehouse',compact('allData'));
    }

    public function store(Request $request){
        $validateData = $request->validate([
            'name'  => 'required',
            'email' => 'required',
            'phone' => 'required',
            'country' => 'required',
            'city'  => 'required',
        ]);

        Warehouse::insert([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'city'  => $request->city,
            'created_at' => now(),
        ]);
       
        $notification = array(
            'message'    => 'Warehouse create successfully!',
            'alert-type' => 'success'
        );
        return redirect()->route('view_warehouse')->with($notification);

    }

    public function update(Request $request, $id){
        $updateData = Warehouse::findOrFail($id);
        $updateData->name    = $request->name;
        $updateData->email   = $request->email;
        $updateData->phone   = $request->phone;
        $updateData->country = $request->country;
        $updateData->city    = $request->city;
        $updateData->update();

        $notification = array(
            'message'    => 'Warehouse update successfully.',
            'alert-type' => 'success',
        );
        return redirect()->back()->with($notification);

    }

    public function delete($id){
        $deleteData = Warehouse::find($id)->delete();
        $notification = array(
            'message'    => 'Warehouse delete success!',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

}
