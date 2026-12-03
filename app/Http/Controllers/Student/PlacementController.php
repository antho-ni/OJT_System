<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Placement;
use Illuminate\Support\Facades\Auth;

class PlacementController extends Controller
{
    public function show()
    {
        $placement = Placement::where('student_id', Auth::id())
            ->with(['site', 'batch'])
            ->first();

        if (!$placement) {
            return redirect()->route('student.dashboard')
                ->with('info', 'You have no placement yet.');
        }

        return view('student.placement.show', compact('placement'));
    }
}
