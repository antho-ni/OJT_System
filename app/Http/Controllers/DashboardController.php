<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\DailyLog;
use App\Models\Placement;
use Illuminate\Http\Request;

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
        $placedStudents = \App\Models\Placement::where('status', 'ongoing')->count();
        $completedStudents = \App\Models\Placement::where('status', 'completed')->count();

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
        $placement = \App\Models\Placement::where('student_id', $user->id)->with('site')->first();
        $totalHours = \App\Models\DailyLog::where('student_id', $user->id)
            ->sum('hours');
        $lastLog = \App\Models\DailyLog::where('student_id', $user->id)
            ->orderBy('log_date', 'desc')
            ->first();

        return view('student.dashboard', compact(
            'placement',
            'totalHours',
            'lastLog'
        ));
    }
}
