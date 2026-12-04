<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Concern;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConcernsController extends Controller
{
    public function index()
    {
        $concerns = Concern::where('student_id', Auth::id())
            ->latest()
            ->paginate(25);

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

        return view('student.concerns.index', compact('concerns', 'announcements'));
    }

    public function create()
    {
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

        return view('student.concerns.create', compact('announcements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'is_private' => ['boolean'],
        ]);

        Concern::create([
            'student_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'is_private' => $request->boolean('is_private'),
            'status' => 'received',
        ]);

        return redirect()->route('student.concerns.index')
            ->with('success', 'Concern submitted.');
    }

    public function show(Concern $concern)
    {
        if ($concern->student_id !== Auth::id()) {
            abort(403);
        }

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

        return view('student.concerns.show', compact('concern', 'announcements'));
    }
}
