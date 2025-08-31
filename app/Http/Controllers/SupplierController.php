<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;


class SupplierController extends Controller
{
    // Show add supplier form
    public function create()
    {
        return view('admin.add_supplier');
    }

    // Store supplier data
    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->company = $request->company;
        $supplier->address = $request->address;
        $supplier->phone = $request->phone;

        try {
            Supplier::create($request->all());
            return redirect()->back()->with('success', 'Supplier added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                // Handle duplicate email or phone error gracefully
                if (str_contains($e->getMessage(), 'suppliers_email_unique')) {
                    return redirect()->back()->with('error', 'Email should be unique.')->withInput();
                } elseif (str_contains($e->getMessage(), 'suppliers_phone_unique')) {
                    return redirect()->back()->with('error', 'Phone number should be unique.')->withInput();
                }
                return redirect()->back()->with('error', 'Duplicate entry detected.')->withInput();
            }

            // Fallback for other DB errors
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
    // Optional: Show all suppliers
    public function index()
    {
        $suppliers = Supplier::all();
        return view('admin.all_suppliers', compact('suppliers'));
    }

    // Show edit supplier form
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('admin.edit_supplier', compact('supplier'));
    }

    // Update supplier data
    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        try {
            $supplier->update($request->all());
            return redirect()->route('all.suppliers')->with('success', 'Supplier updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                if (str_contains($e->getMessage(), 'suppliers_email_unique')) {
                    return redirect()->back()->with('error', 'Email should be unique.')->withInput();
                } elseif (str_contains($e->getMessage(), 'suppliers_phone_unique')) {
                    return redirect()->back()->with('error', 'Phone number should be unique.')->withInput();
                }
                return redirect()->back()->with('error', 'Duplicate entry detected.')->withInput();
            }
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    // Delete supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        try {
            $supplier->delete();
            return redirect()->route('all.suppliers')->with('success', 'Supplier deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('all.suppliers')->with('error', 'Failed to delete supplier. Please try again.');
        }
    }
}
