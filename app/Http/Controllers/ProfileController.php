<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'password' => [
                'nullable',
                'string',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,16}$/'
            ],
        ]);

        try {
            $user->name = $request->name;
            $user->phone = $request->phone;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            /** @var \App\Models\User $user */
            $user->save();

            return redirect()->route('profile')->with('success', 'Profile updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1062) { 
                if (str_contains($e->getMessage(), 'users_email_unique')) {
                    return redirect()->back()->with('error', 'This email is already taken.');
                }
                if (str_contains($e->getMessage(), 'users_phone_unique')) {
                    return redirect()->back()->with('error', 'This phone number is already taken.');
                }
            }
            return redirect()->back()->with('error', 'We couldn’t update your profile. Please try again.');
        }
    }
}
