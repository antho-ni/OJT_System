<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Requirement;
use App\Models\StudentRequirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RequirementsController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Get the student's batch from their application/placement
        $batchId = \App\Models\Application::where('student_id', $student->id)
            ->whereIn('status', ['applied', 'approved', 'placed', 'ongoing', 'completed'])
            ->value('batch_id');

        if (!$batchId) {
            $placement = \App\Models\Placement::where('student_id', $student->id)->first();
            $batchId = $placement?->batch_id;
        }

        $batch = $batchId ? \App\Models\Batch::find($batchId) : null;

        $requirements = collect();
        if ($batch) {
            $requirements = Requirement::where('batch_id', $batch->id)
                ->orderBy('sort_order')
                ->get()
                ->map(function ($req) use ($student) {
                    $sr = StudentRequirement::where('student_id', $student->id)
                        ->where('requirement_id', $req->id)
                        ->first();
                    $req->student_status = $sr?->status ?? 'missing';
                    $req->submitted_file = $sr?->submitted_file;
                    $req->notes = $sr?->notes;
                    return $req;
                });
        }

        return view('student.requirements.index', compact('batch', 'requirements'));
    }

    public function store(Request $request, Requirement $requirement)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:5120'], // 5MB max
            'notes' => ['nullable', 'string'],
        ]);

        $path = $request->file('file')->store('requirements/' . Auth::id(), 'public');

        StudentRequirement::updateOrCreate(
            ['student_id' => Auth::id(), 'requirement_id' => $requirement->id],
            [
                'status' => 'submitted',
                'submitted_file' => $path,
                'submitted_at' => now(),
                'notes' => $validated['notes'],
            ]
        );

        return back()->with('success', 'Requirement submitted.');
    }
}
