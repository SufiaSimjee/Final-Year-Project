<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    // Admin view to create employee
    public function createForAdmin()
    {
        return view('auth.admin-create-employee'); // Blade form for admin
    }

    // Admin stores new employee
    public function storeForAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => [
                'required',
                'string',
                'confirmed',
                'min:8',
                'max:16',
                'regex:/^(?=.*[a-z])(?=.*[A-Z]).{8,16}$/'
            ],
        ], [
            'password.regex' => 'Password must be 8-16 characters long and include at least one uppercase and one lowercase letter.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'employer',
            'password' => Hash::make($request->password),
        ]);

        // Send email verification
        $user->sendEmailVerificationNotification();

        return redirect()->route('admin.create-employee')
                         ->with('success', 'Employee created successfully. Verification email sent.');
    }

    public function index()
    {
        $employees = User::where('role', 'employer')->get();
        return view('auth.admin-list-employee', compact('employees'));
    }

    // ------------------- Edit Employee -------------------
    // public function editForAdmin($id)
    // {
    //     $employee = User::findOrFail($id);
    //     return view('admin.employees.edit', compact('employee'));
    // }

    // ------------------- Update Employee -------------------
    // public function updateForAdmin(Request $request, $id)
    // {
    //     $employee = User::findOrFail($id);

    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|max:255|unique:users,email,' . $employee->id,
    //         'phone' => 'required|string|max:20|unique:users,phone,' . $employee->id,
    //         'password' => ['nullable', 'string', 'confirmed', 'min:8', 'max:16'],
    //     ]);

    //     $employee->name = $request->name;
    //     $employee->email = $request->email;
    //     $employee->phone = $request->phone;

    //     if ($request->password) {
    //         $employee->password = Hash::make($request->password);
    //     }

    //     $employee->save();

    //     return redirect()->route('admin.employees')->with('success', 'Employee updated successfully.');
    // }

    // ------------------- Delete Employee -------------------
    public function destroyForAdmin($id)
    {
        $employee = User::findOrFail($id);
        $employee->delete();

        return redirect()->route('auth.admin-list-employee')->with('success', 'Employee deleted successfully.');
    }
}
