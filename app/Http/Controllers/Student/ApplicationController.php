<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Batch;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['site', 'batch'])
            ->where('student_id', Auth::id())
            ->latest()
            ->paginate(25);

        return view('student.applications.index', compact('applications'));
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
