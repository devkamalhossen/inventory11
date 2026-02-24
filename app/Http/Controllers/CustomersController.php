<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    public function view(){
        $allData = Customer::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.customer.view_customer',compact('allData'));
    }

    public function store(Request $request){
        $validateData = $request->validate([
            'name'  => 'required',
            'email' => 'required',
            'phone' => 'required',
            'country' => 'required',
            'city'  => 'required',
            'address' => 'required',
            'dob'   => 'required',
        ]);

        Customer::insert([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'city'  => $request->city,
            'address' => $request->address,
            'dob'   => $request->dob,
        ]);
       
        $notification = array(
            'message'    => 'Customer create successfully!',
            'alert-type' => 'success'
        );
        return redirect()->route('view_customer')->with($notification);

    }

    public function update(Request $request, $id){
        $updateData = Customer::findOrFail($id);
        $updateData->name    = $request->name;
        $updateData->email   = $request->email;
        $updateData->phone   = $request->phone;
        $updateData->country = $request->country;
        $updateData->city    = $request->city;
        $updateData->address = $request->address;
        $updateData->dob     = $request->dob;
        $updateData->update();

        $notification = array(
            'message'    => 'Customer update successfully.',
            'alert-type' => 'success',
        );
        return redirect()->back()->with($notification);

    }

    public function delete($id){
        $deleteData = Customer::find($id)->delete();
        $notification = array(
            'message'    => 'Customer delete success!',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

}
