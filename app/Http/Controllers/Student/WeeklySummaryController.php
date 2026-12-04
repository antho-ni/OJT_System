<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Application;
use App\Models\DailyLog;
use App\Models\DtrUpload;
use App\Models\Placement;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;

class WeeklySummaryController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        // Default to current week
        $start = request('start', now()->startOfWeek()->format('Y-m-d'));
        $weekStart = Carbon::parse($start);
        $weekEnd = $weekStart->copy()->endOfWeek();

        $logs = DailyLog::where('student_id', $studentId)
            ->whereBetween('log_date', [$weekStart, $weekEnd])
            ->orderBy('log_date')
            ->get();

        $totalHours = $logs->sum('hours');
        $daysLogged = $logs->count();
        $taskMix = [];

        foreach ($logs as $log) {
            if ($log->category_tags) {
                foreach (explode(',', $log->category_tags) as $tag) {
                    $tag = trim($tag);
                    if (!isset($taskMix[$tag])) {
                        $taskMix[$tag] = 0;
                    }
                    $taskMix[$tag] += (float) $log->hours;
                }
            }
        }

        arsort($taskMix);
        $taskMix = collect($taskMix);

        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        // Widget data
        $placement = Placement::where('student_id', $studentId)->with('site')->first();
        $totalHoursAll = DailyLog::where('student_id', $studentId)->sum('hours');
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

        return view('student.weekly_summary.index', compact(
            'logs', 'totalHours', 'daysLogged', 'taskMix',
            'weekStart', 'weekEnd', 'prevWeek', 'nextWeek',
            'placement', 'totalHoursAll', 'hoursThisWeek',
            'hasLogYesterday', 'dtrUploadedThisWeek',
            'latestApplication', 'announcements'
        ));
    }
}
