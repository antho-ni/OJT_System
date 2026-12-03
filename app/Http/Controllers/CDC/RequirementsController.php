<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequirementsController extends Controller
{
    public function index(Request $request)
    {
        $batchId = $request->get('batch_id');

        $batch = null;
        if ($batchId) {
            $batch = Batch::find($batchId);
        } else {
            $batch = Batch::where('status', 'open')->first();
        }

        $batches = Batch::orderBy('term', 'desc')->get();

        $requirements = collect();
        $students = collect();

        if ($batch) {
            $requirements = Requirement::where('batch_id', $batch->id)
                ->orderBy('sort_order')
                ->get();

            $students = User::where('role', 'student')
                ->where('is_active', true)
                ->get();
        }

        return view('cdc.requirements.index', compact('batch', 'batches', 'requirements', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => ['required', 'exists:batches,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_required' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Requirement::create([
            'batch_id' => $validated['batch_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_required' => $request->boolean('is_required'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Requirement added.');
    }

    public function update(Request $request, Requirement $requirement)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_required' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $requirement->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_required' => $request->boolean('is_required'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Requirement updated.');
    }

    public function destroy(Requirement $requirement)
    {
        $requirement->delete();
        return back()->with('success', 'Requirement deleted.');
    }

    public function updateStudent(Request $request, User $student, Requirement $requirement)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:missing,submitted,approved,rejected'],
            'notes' => ['nullable', 'string'],
        ]);

        \App\Models\StudentRequirement::updateOrCreate(
            ['student_id' => $student->id, 'requirement_id' => $requirement->id],
            [
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'reviewed_by' => Auth::id(),
                'approved_at' => $validated['status'] === 'approved' ? now() : null,
            ]
        );

        return back()->with('success', 'Requirement status updated.');
    }
}
