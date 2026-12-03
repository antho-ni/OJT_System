<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Batch;
use App\Models\Placement;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationsController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(['student', 'site', 'batch']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        $applications = $query->latest()->paginate(25)->withQueryString();
        $batches = Batch::orderBy('term', 'desc')->get();
        $statuses = ['applied', 'approved', 'rejected', 'placed', 'ongoing', 'completed'];

        return view('cdc.applications.index', compact('applications', 'batches', 'statuses'));
    }

    public function show(Application $application)
    {
        $application->load(['student', 'site', 'batch', 'reviewedBy']);
        return view('cdc.applications.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_notes' => ['nullable', 'string'],
        ]);

        $application->update([
            'status' => $validated['status'],
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
        ]);

        // If approved, create a placement
        if ($validated['status'] === 'approved') {
            Placement::firstOrCreate([
                'student_id' => $application->student_id,
                'batch_id' => $application->batch_id,
            ], [
                'site_id' => $application->site_id,
                'schedule' => $application->site->schedule,
                'required_hours' => 240, // default OJT hours
                'status' => 'ongoing',
            ]);

            // Increment filled slots
            $siteSlot = \App\Models\SiteSlot::where('site_id', $application->site_id)
                ->where('batch_id', $application->batch_id)
                ->first();
            if ($siteSlot) {
                $siteSlot->increment('filled_slots');
                if ($siteSlot->filled_slots >= $siteSlot->total_slots) {
                    $siteSlot->update(['status' => 'full']);
                }
            }
        }

        return redirect()->route('cdc.applications.index')
            ->with('success', 'Application ' . $validated['status'] . '.');
    }
}
