<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DailyLog;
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

        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        return view('student.weekly_summary.index', compact(
            'logs', 'totalHours', 'daysLogged', 'taskMix',
            'weekStart', 'weekEnd', 'prevWeek', 'nextWeek'
        ));
    }
}
