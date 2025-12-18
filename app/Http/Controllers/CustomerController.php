<?php

namespace App\Http\Controllers;

use App\Models\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    function index()
    {
        $customers = Customer::paginate(6);
        return view('customers.index', compact('customers'));
    }
    function create()
    {
        return view('customers.create');
    }
    function save(Request $request)
    {
        // print_r($request->all());
    
        $request->validate([
            'full_name'=> ['required','min:3'],
            'email'=> ['required','unique:customers'],
            'phone'=>['numeric','min:8'],
            'address'=>['nullable']
        ]);

        
        $imgName = "";
        if($request->hasFile('photo')){
            $imgName = Str::slug($request->full_name).".".$request->file('photo')->extension();
            $request->file('photo')->storeAs('photo/customer',$imgName,'public');
        }

        $customer = new Customer();
        $customer->full_name = $request->full_name;
        $customer->photo = $imgName;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->address = $request->address;
        $customer->save();
        return redirect('/customers');
    }
    function edit($id)
    {
        $customer = Customer::find($id);
        return view('customers.edit', compact('customer'));
    }

    function update(Request $request, $id)
    {
        $customer = Customer::find($id);

        if($request->hasFile('photo')){

            if($customer->photo && Storage::disk('public')->exists('/photo/customer/'.$customer->photo)){
            Storage::disk('public')->delete('/photo/customer/'.$customer->photo); }

            $imgName = Str::slug($request->full_name).".".$request->file('photo')->extension();
            $request->file('photo')->storeAs('photo/customer',$imgName,'public');
        }

        $customer->full_name = $request->full_name;
        $customer->photo = $imgName;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->address = $request->address;

        $customer->update();
        return redirect('/customers');
    }

    function delete($id)
    {
        $customer = Customer::find($id);

        if($customer->photo && Storage::disk('public')->exists('/photo/customer/'.$customer->photo)){
            Storage::disk('public')->delete('/photo/customer/'.$customer->photo);
        }
        $customer->delete();
        return redirect('/customers');
    }
}
