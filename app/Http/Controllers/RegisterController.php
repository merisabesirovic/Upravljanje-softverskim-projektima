<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RegisterController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required",
            "roles" => "required"
        ]);

        if ($request->roles === 'admin') {
            return back()->withErrors(['roles' => 'You cannot register as admin.']);
        }

        $isApproved = $request->roles !== 'trainer';

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "is_approved" => $isApproved
        ]);

        $user->assignRole($request->roles);

         if ($request->roles === 'trainer') {
            return back()->with('status', 'Your registration as trainer is pending admin approval.');
        }

        return back()->with('status', 'Registration successful! You can now log in.');
    
    }
}