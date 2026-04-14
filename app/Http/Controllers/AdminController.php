<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Note;
use App\Models\ImportSession;
use App\Models\Publication;
use App\Imports\AcademicResultsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        \Illuminate\Support\Facades\Log::info('AdminController@dashboard reached for user: ' . auth()->user()->identifiant);
        $etabId = Auth::user()->etablissement_id;
        
        $stats = [
            'total_students' => User::where('etablissement_id', '=', $etabId)->where('role', '=', 'student')->count(),
            'average_grade' => Note::whereHas('user', function($q) use ($etabId) {
                $q->where('etablissement_id', $etabId);
            })->avg('valeur') ?? 0,
            'pending_imports' => ImportSession::where('etablissement_id', '=', $etabId)->count(),
            'published_results' => Publication::where('etablissement_id', '=', $etabId)->where('is_published', '=', true)->count(),
        ];

        $recentNotes = Note::whereHas('user', function($q) use ($etabId) {
            $q->where('etablissement_id', $etabId);
        })->with(['user', 'matiere'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentNotes'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv',
            'session_name' => 'required|string',
        ]);

        $etabId = Auth::user()->etablissement_id;

        Excel::import(new AcademicResultsImport($etabId, $request->session_name), $request->file('excel_file'));

        return back()->with('success', __('common.success'));
    }

    public function configure(Request $request)
    {
        $etab = Auth::user()->etablissement;

        $request->validate([
            'nom' => 'sometimes|string',
            'couleur_primaire' => 'sometimes|string',
            'couleur_secondaire' => 'sometimes|string',
            'couleur_tertiaire' => 'sometimes|string',
            'logo' => 'sometimes|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $etab->update($request->except('logo'));

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $etab->update(['logo' => $path]);
        }

        return back()->with('success', __('common.success'));
    }
}
