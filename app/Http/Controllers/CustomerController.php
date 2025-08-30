<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Show all customers
    public function index()
    {
        $customers = Customer::all();
        return view('Admin.all_customers', compact('customers'));
    }

    // Show create form
    public function create()
    {
        return view('Admin.add_customer');
    }

    // Store customer
    public function store(Request $request)
    {
        try {
            Customer::create($request->all());
            return redirect()->back()->with('success', 'Customer added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                if (str_contains($e->getMessage(), 'customers_email_unique')) {
                    return redirect()->back()->with('error', 'Email should be unique.')->withInput();
                } elseif (str_contains($e->getMessage(), 'customers_phone_unique')) {
                    return redirect()->back()->with('error', 'Phone number should be unique.')->withInput();
                }
            }
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    // Show edit form
    public function edit($id)
    {
        $customers = Customer::where('id', $id)->first();
        return view('Admin.edit_customer', compact('customers'));
    }

    // Update customer data
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        try {
            // Update customer data using all input from the request
            $customer->update($request->all());

            return redirect()->route('all.customers')->with('success', 'Customer updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                if (str_contains($e->getMessage(), 'customers_email_unique')) {
                    return redirect()->back()->with('error', 'Email should be unique.')->withInput();
                } elseif (str_contains($e->getMessage(), 'customers_phone_unique')) {
                    return redirect()->back()->with('error', 'Phone number should be unique.')->withInput();
                }
                return redirect()->back()->with('error', 'Duplicate entry detected.')->withInput();
            }
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }


    // Delete customer
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        try {
            $customer->delete();
            return redirect()->route('all.customers')->with('success', 'Customer deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('all.customers')->with('error', 'Failed to delete customer. Please try again.');
        }
    }
}
