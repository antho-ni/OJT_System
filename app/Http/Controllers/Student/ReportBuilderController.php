<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Application;
use App\Models\DailyLog;
use App\Models\Placement;
use Illuminate\Support\Facades\Auth;

class ReportBuilderController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $placement = Placement::where('student_id', $studentId)
            ->with('site')
            ->first();

        if (!$placement) {
        return redirect()->route('dashboard')
            ->with('info', 'You need a placement before building a report.');
        }

        $logs = DailyLog::where('student_id', $studentId)
            ->orderBy('log_date')
            ->get();

        $totalHours = $logs->sum('hours');
        $taskCategories = [];

        foreach ($logs as $log) {
            if ($log->category_tags) {
                foreach (explode(',', $log->category_tags) as $tag) {
                    $tag = trim($tag);
                    if (!isset($taskCategories[$tag])) {
                        $taskCategories[$tag] = ['hours' => 0, 'count' => 0];
                    }
                    $taskCategories[$tag]['hours'] += (float) $log->hours;
                    $taskCategories[$tag]['count']++;
                }
            }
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

        return view('student.report_builder.index', compact(
            'placement', 'logs', 'totalHours', 'taskCategories',
            'latestApplication', 'announcements'
        ));
    }
}
