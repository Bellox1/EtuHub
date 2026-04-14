<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard(\App\Services\PredictionService $predictionService)
    {
        $user = Auth::user()->load(['classe', 'groupe']);
        
        $analysis = $predictionService->analyze($user);

        $latestNotes = Note::where('user_id', '=', $user->id)
            ->with('matiere')
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', [
            'user' => $user,
            'latestNotes' => $latestNotes,
            'average' => $analysis['global_average'],
            'predicted' => $analysis['global_predicted'],
            'subjects' => $analysis['subjects'],
            'alerts' => $analysis['alerts'],
            'mastery_index' => $analysis['mastery_index'],
        ]);
    }
}
