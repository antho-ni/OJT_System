<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Application;
use App\Models\Batch;
use App\Models\Placement;
use App\Models\Requirement;
use App\Models\StudentRequirement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RequirementsController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        $student = Auth::user();

        // Get the student's batch from their application/placement
        $batchId = Application::where('student_id', $studentId)
            ->whereIn('status', ['applied', 'approved', 'placed', 'ongoing', 'completed'])
            ->value('batch_id');

        if (!$batchId) {
            $placement = Placement::where('student_id', $studentId)->first();
            $batchId = $placement?->batch_id;
        }

        $batch = $batchId ? Batch::find($batchId) : null;

        $requirements = collect();
        $submittedCount = 0;
        if ($batch) {
            $requirements = Requirement::where('batch_id', $batch->id)
                ->orderBy('sort_order')
                ->get()
                ->map(function ($req) use ($studentId, &$submittedCount) {
                    $sr = StudentRequirement::where('student_id', $studentId)
                        ->where('requirement_id', $req->id)
                        ->first();
                    $req->student_status = $sr?->status ?? 'missing';
                    $req->submitted_file = $sr?->submitted_file;
                    $req->notes = $sr?->notes;
                    if ($sr?->status === 'submitted' || $sr?->status === 'approved') {
                        $submittedCount++;
                    }
                    return $req;
                });
        }

        $latestApplication = Application::where('student_id', $studentId)->latest()->first();
        $announcements = Announcement::where(function ($q) {
            $q->where('target_audience', 'all')
              ->orWhere(function ($q2) {
                  $q2->where('target_audience', 'course')
                     ->where('course_id', Auth::user()->course);
              });
        })->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        })->latest()->limit(5)->get();

        return view('student.requirements.index', compact(
            'batch', 'requirements', 'submittedCount',
            'latestApplication', 'announcements'
        ));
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
