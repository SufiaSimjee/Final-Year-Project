<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Show profile form
    public function edit()
    {
        $user = Auth::user();
        return view('profile', compact('user')); 
    }

    // Update profile
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'password' => [
                'nullable',            
                'string',
                'confirmed',           
                'min:8',
                'max:16',
                'regex:/^(?=.*[a-z])(?=.*[A-Z]).{8,16}$/'
            ],
        ]);

        // Update allowed fields
        $user->name = $request->name;
        $user->phone = $request->phone;

        // Only update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        /** @var \App\Models\User $user */
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}
