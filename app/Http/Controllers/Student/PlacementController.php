<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\DailyLog;
use App\Models\Placement;
use App\Models\StudentRequirement;
use App\Models\DtrUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PlacementController extends Controller
{
    public function show()
    {
        $studentId = Auth::id();

        $placement = Placement::where('student_id', $studentId)
            ->with(['site', 'batch'])
            ->first();

        if (!$placement) {
            return redirect()->route('dashboard')
                ->with('info', 'You have no placement yet.');
        }

        // Widget data
        $totalHours = DailyLog::where('student_id', $studentId)->sum('hours');
        $hoursThisWeek = DailyLog::where('student_id', $studentId)
            ->whereBetween('log_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('hours');

        $dtrUploadedThisWeek = DtrUpload::where('student_id', $studentId)
            ->whereBetween('week_start', [now()->startOfWeek(), now()->endOfWeek()])
            ->exists();

        $yesterday = now()->subDay()->format('Y-m-d');
        $hasLogYesterday = DailyLog::where('student_id', $studentId)
            ->where('log_date', $yesterday)
            ->exists();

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

        return view('student.placement.show', compact(
            'placement', 'totalHours', 'hoursThisWeek',
            'dtrUploadedThisWeek', 'hasLogYesterday', 'announcements'
        ));
    }
}
