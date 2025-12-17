<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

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
        $customer = new Customer();
        $customer->full_name = $request->full_name;
        $customer->photo = $request->photo;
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
        $customer->full_name = $request->full_name;
        $customer->photo = $request->photo;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->address = $request->address;
        $customer->update();
        return redirect('/customers');
    }

    function delete($id)
    {
        $customer = Customer::find($id);
        $customer->delete();
        return redirect('/customers');
    }
}
