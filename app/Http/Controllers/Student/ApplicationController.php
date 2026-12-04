<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Announcement;
use App\Models\Batch;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $applications = Application::with(['site', 'batch'])
            ->where('student_id', $studentId)
            ->latest()
            ->paginate(25);

        $latestApplication = $applications->first();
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

        return view('student.applications.index', compact(
            'applications', 'latestApplication', 'announcements'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_id' => ['required', 'exists:sites,id'],
            'batch_id' => ['required', 'exists:batches,id'],
        ]);

        // Prevent duplicate application for same batch
        $existing = Application::where('student_id', Auth::id())
            ->where('batch_id', $validated['batch_id'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have an application for this batch.');
        }

        Application::create([
            'student_id' => Auth::id(),
            'site_id' => $validated['site_id'],
            'batch_id' => $validated['batch_id'],
            'status' => 'applied',
        ]);

        return back()->with('success', 'Application submitted.');
    }
}
