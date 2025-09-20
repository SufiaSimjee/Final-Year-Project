<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    // View create employee form (for admin and manager)
    public function createForAdmin()
    {
        return view('auth.create-employee');
    }

    // add new employee (manager and staff)
    public function storeForAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'role' => 'required|string',
            'password' => [
                'required',
                'string',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,16}$/'
            ],
        ], [
            'password.regex' => 'Password must be 8–16 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' =>  $request->role,
            'password' => Hash::make($request->password),
        ]);

        // Send email verification
        $user->sendEmailVerificationNotification();

        return redirect()->back()
            ->with('success', 'User created successfully. Verification email sent.');
    }

    // view employee list 
    public function index()
    {
        $userRole = Auth::user()->role;

        if ($userRole === 'admin') {
            $employees = User::whereIn('role', ['manager', 'employee'])->get();
        } elseif ($userRole === 'manager') {
            $employees = User::where('role', 'employee')->get();
        } else {
            abort(403, 'Unauthorized.');
        }

        return view('auth.admin-list-employee', compact('employees'));
    }

    // delete employee
    public function destroyForAdmin($id)
    {
        $employee = User::findOrFail($id);
        $employee->delete();

        return redirect()->route('auth.admin-list-employee')->with('success', 'Employee deleted successfully.');
    }

     // Update employee role only
    public function updateRole(Request $request, $id)
    {
        // Only admin can update roles
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'role' => 'required|in:admin,manager,employee',
        ]);

        $employee = User::findOrFail($id);
        $employee->role = $request->role;
        $employee->save();

        return redirect()->back()->with('success', 'Employee role updated successfully.');
    }

    // using postman to add new admin
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => [
                'required',
                'string',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,16}$/'
            ],
        ], [
            'password.regex' => 'Password must be 8–16 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'admin',
            'password' => Hash::make($request->password),
        ]);

        $user->sendEmailVerificationNotification();

        return response()->json([
            'success' => true,
            'message' => 'Admin created successfully. Verification email sent.',
            'user' => $user
        ], 201);
    }
}
