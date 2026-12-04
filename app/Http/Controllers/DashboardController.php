<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DailyLog;
use App\Models\Placement;
use App\Models\Site;
use App\Models\StudentRequirement;
use App\Models\Application;
use App\Models\DtrUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isCdc()) {
            return $this->cdcDashboard();
        }

        return $this->studentDashboard($user);
    }

    protected function cdcDashboard()
    {
        $totalSites = Site::count();
        $activeSites = Site::where('is_archived', false)->count();
        $totalStudents = \App\Models\User::where('role', 'student')->count();
        $placedStudents = Placement::where('status', 'ongoing')->count();
        $completedStudents = Placement::where('status', 'completed')->count();

        return view('cdc.dashboard', compact(
            'totalSites',
            'activeSites',
            'totalStudents',
            'placedStudents',
            'completedStudents'
        ));
    }

    protected function studentDashboard($user)
    {
        $placement = Placement::where('student_id', $user->id)->with('site')->first();
        $totalHours = DailyLog::where('student_id', $user->id)->sum('hours');
        $lastLog = DailyLog::where('student_id', $user->id)
            ->orderBy('log_date', 'desc')
            ->first();

        // Announcements for this student (all or their course, not expired)
        $announcements = Announcement::where(function ($q) use ($user) {
            $q->where('target_audience', 'all')
              ->orWhere(function ($q2) use ($user) {
                  $q2->where('target_audience', 'course')
                     ->where('course_id', $user->course);
              });
        })->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        })->latest()->limit(5)->get();

        // Pending requirements count
        $pendingRequirementsCount = StudentRequirement::where('student_id', $user->id)
            ->where('status', 'missing')
            ->count();

        // Latest application
        $latestApplication = Application::where('student_id', $user->id)
            ->with('site', 'batch')
            ->latest()
            ->first();

        // Hours logged this week
        $hoursThisWeek = DailyLog::where('student_id', $user->id)
            ->whereBetween('log_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('hours');

        // DTR uploaded this week?
        $dtrUploadedThisWeek = DtrUpload::where('student_id', $user->id)
            ->whereBetween('week_start', [now()->startOfWeek(), now()->endOfWeek()])
            ->exists();

        // Log yesterday?
        $yesterday = now()->subDay()->format('Y-m-d');
        $hasLogYesterday = DailyLog::where('student_id', $user->id)
            ->where('log_date', $yesterday)
            ->exists();

        return view('student.dashboard', compact(
            'placement',
            'totalHours',
            'lastLog',
            'announcements',
            'pendingRequirementsCount',
            'latestApplication',
            'hoursThisWeek',
            'dtrUploadedThisWeek',
            'hasLogYesterday'
        ));
    }
}
