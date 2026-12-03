<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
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
            return redirect()->route('student.dashboard')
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

        return view('student.report_builder.index', compact(
            'placement', 'logs', 'totalHours', 'taskCategories'
        ));
    }
}
