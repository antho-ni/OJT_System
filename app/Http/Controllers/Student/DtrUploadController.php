<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Application;
use App\Models\DailyLog;
use App\Models\Placement;
use App\Models\DtrUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DtrUploadController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $uploads = DtrUpload::where('student_id', $studentId)
            ->latest()
            ->paginate(25);

        // Widget data
        $placement = Placement::where('student_id', $studentId)->with('site')->first();
        $totalHours = DailyLog::where('student_id', $studentId)->sum('hours');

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

        return view('student.dtr_uploads.index', compact(
            'uploads', 'placement', 'totalHours',
            'latestApplication', 'announcements'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'week_start' => ['required', 'date'],
            'week_end' => ['required', 'date', 'after_or_equal:week_start'],
            'photo' => ['required', 'image', 'max:5120'], // 5MB max
        ]);

        $path = $request->file('photo')->store('dtr_uploads/' . Auth::id(), 'public');

        DtrUpload::updateOrCreate(
            ['student_id' => Auth::id(), 'week_start' => $validated['week_start']],
            [
                'week_end' => $validated['week_end'],
                'photo_url' => $path,
                'status' => 'pending',
            ]
        );

        return back()->with('success', 'DTR uploaded for CDC verification.');
    }
}
