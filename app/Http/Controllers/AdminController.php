<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showPending()
    {
        // Get users with 'trainer' role who are not approved
        $pendingTrainers = User::whereHas('roles', function($query) {
            $query->where('name', 'trainer');
        })->where('is_approved', false)->get();

        return view('admin.pending', compact('pendingTrainers'));
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);
        return back()->with('status', "{$user->name} has been approved as a trainer.");
    }

    public function reject(User $user)
    {
        $user->delete();
        return back()->with('status', "{$user->name}'s trainer request has been rejected and deleted.");
    }
}