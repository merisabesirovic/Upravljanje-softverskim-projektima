<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\User;
use App\Models\Review;


use Illuminate\Support\Facades\Auth;


class TrainingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $query = Training::with('trainer');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('trainer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Simple price sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc'); // Cheapest first
                    break;
                    
                case 'price_desc':
                    $query->orderBy('price', 'desc'); // Most expensive first
                    break;
                    
                default:
                    $query->orderBy('created_at', 'desc'); // Default: newest first
                    break;
            }
        } else {
            // Default sorting if no sort parameter
            $query->orderBy('created_at', 'desc');
        }

        $trainings = $query->paginate(12);

        return view('trainings.index', compact('trainings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('trainings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   $request->validate([
        "title" => "required",
        "description" => "required",
        "price" => "required",
        "duration" => "required",
        "max_clients" => "required"

        ]);
        Training::create([
            "trainer_id" => Auth::id(),
            "title" => $request->title,
            "description" => $request->description,
            "price" => $request->price,
            "duration" => $request->duration,
            "max_clients" => $request->max_clients
        ]);
        $user = User::find(Auth::id());
        $user->has_training = true;
        $user->save();
        return redirect()->route("availability");
    }
    

    /**
     * Display the specified resource.
     */
public function show($id)
{
    $training = Training::with('trainer')->findOrFail($id);
    
    $reviews = Review::whereHas('booking', function($query) use ($id) {
            $query->where('training_id', $id);
        })
        ->where('reviewer_id', '!=', $training->trainer_id) // Exclude trainer's own reviews
        ->with(['reviewer', 'booking'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('trainings.show', compact('training', 'reviews'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $training = Training::find($id);
        return view("trainings.edit", compact("training"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
        "title" => "required",
        "description" => "required",
        "price" => "required",
        "duration" => "required",
        "max_clients" => "required"
        ]);
        $training = Training::find($id);
            $training->title = $request->title;
            $training->description = $request->description;
            $training->price = $request->price;
            $training->duration = $request->duration;
            $training->max_clients = $request->max_clients;
            $training->save();
        return redirect()->route("availability");


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $training = Training::find($id);
        $training->delete();
        return redirect()->route("trainings.index");
    }
    
}
