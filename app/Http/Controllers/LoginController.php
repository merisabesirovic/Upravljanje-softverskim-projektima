<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->hasRole('trainer') && !$user->is_approved) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has not been approved by the admin yet.',
                ])->onlyInput('email');
            }
            if($user->has_training && $user->hasRole('trainer')){
                return redirect()->route('availability');
            }
            else if($user->hasRole('trainer')){
                return redirect()->intended('trainings/create');
            }
            else if($user->hasRole('admin')){
                return redirect()->intended('users');
            }
            else{
                return redirect()->intended('trainings');

            }

        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}
