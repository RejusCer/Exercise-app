<?php

namespace App\Http\Controllers;

use App\Models\ExerciseDay;
use Illuminate\Http\Request;

class ExerciseDayController extends Controller
{
    public function index(){
        $title = "Dashboard";
        $exercise_day_plans = ExerciseDay::all();

        return view('dashboard', compact('title', 'exercise_day_plans'));
    }

    public function store(Request $request){
        $request->validate([
            "name" => "required|string|max:255",
            "slug" => [
                "required",
                "string",
                "max:255",
                "unique:exercise_days,slug",
                "regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/" // check if valid slug
                ]
        ]);

        $exerciseDay = ExerciseDay::create([
            'name' => $request->name,
            'slug' => $request->slug
        ]);

        return redirect()->route('dashboard')->with('success', 'Pratimo dienos planas sėkmingai sukurtas!');
    }

    public function show(ExerciseDay $exerciseDay){
        $title = $exerciseDay->name;

        return view("exerciseDay", compact("title", "exerciseDay"));
    }
}
