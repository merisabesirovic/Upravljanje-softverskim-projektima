<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FitnessProfile;
use App\Models\User;



class FitnessProfileController extends Controller
{
    public function create() {
        return view('fitness.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'height' => 'required|numeric',
            'weight' => 'required|numeric',
            'age' => 'required|integer',
            'gender' => 'required',
            'goal' => 'required'
        ]);

        $bmi = $validated['weight'] / pow($validated['height']/100, 2);
        $calories = $this->calculateCalories($validated['weight'], $validated['height'], $validated['age'], $validated['gender'], $validated['goal']);

        FitnessProfile::create([
            'user_id' => auth()->id(),
            ...$validated,
            'bmi' => $bmi,
            'calorie_intake' => $calories
        ]);

        $user = User::find(auth()->id());
        $user->has_fitness_profile = true;
        $user->save();

        return redirect()->route('fitness.show')->with('success', 'Profil kreiran!');
    }


    
    private function calculateCalories($weight, $height, $age, $gender, $goal) {
        $bmr = $gender === 'male'
            ? 88.36 + (13.4 * $weight) + (4.8 * $height) - (5.7 * $age)
            : 447.6 + (9.2 * $weight) + (3.1 * $height) - (4.3 * $age);

        if ($goal === 'gain') $bmr += 300;
        if ($goal === 'lose') $bmr -= 300;

        return round($bmr);
    }

public function show()
{
    $profile = FitnessProfile::where('user_id', auth()->id())->first();
    
    if (!$profile) {
        return redirect()->route('fitness.create')
            ->with('message', 'You need to create your fitness profile first.');
    }

    $entries = $profile->progressEntries()->latest()->get() ?? collect();


    return view('fitness.show', compact('profile', 'entries'));
}

}

