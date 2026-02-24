<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function view(){
        $allData = Supplier::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.supplier.view_supplier',compact('allData'));
    }

    public function store(Request $request){
        $validateData = $request->validate([
            'name'  => 'required',
            'email' => 'required',
            'phone' => 'required',
            'country' => 'required',
            'city'  => 'required',
            'address' => 'required',
        ]);

        Supplier::insert([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'city'  => $request->city,
            'address' => $request->city,
            'created_at' => now(),
        ]);
       
        $notification = array(
            'message'    => 'Supplier create successfully!',
            'alert-type' => 'success'
        );
        return redirect()->route('view_supplier')->with($notification);

    }

    public function update(Request $request, $id){
        $updateData = Supplier::findOrFail($id);
        $updateData->name    = $request->name;
        $updateData->email   = $request->email;
        $updateData->phone   = $request->phone;
        $updateData->country = $request->country;
        $updateData->city    = $request->city;
        $updateData->address = $request->address;
        $updateData->update();

        $notification = array(
            'message'    => 'Supplier update successfully.',
            'alert-type' => 'success',
        );
        return redirect()->back()->with($notification);

    }

    public function delete($id){
        $deleteData = Supplier::find($id)->delete();
        $notification = array(
            'message'    => 'Supplier delete success!',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

}
