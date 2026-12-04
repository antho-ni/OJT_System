<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\DailyLog;
use App\Models\Site;
use App\Models\StudentRequirement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class SiteBrowseController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $query = Site::query()->where('is_archived', false)->with('courses');

        if ($course = request('course')) {
            $query->whereHas('courses', fn($q) => $q->where('courses.id', $course));
        }

        if (request('allowance') === 'true') {
            $query->where('allowance', true);
        }

        if (request('available') === 'true') {
            $query->whereHas('slots', fn($q) => $q->where('status', 'open'));
        }

        $sites = $query->orderBy('company_name')->paginate(25)->withQueryString();
        $courses = Course::orderBy('code')->get();

        // Widget data
        $latestApplication = Application::where('student_id', $studentId)->latest()->first();
        $announcements = Announcement::where(function ($q) use ($studentId) {
            $q->where('target_audience', 'all')
              ->orWhere(function ($q2) use ($studentId) {
                  $q2->where('target_audience', 'course')
                     ->where('course_id', Auth::user()->course);
              });
        })->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        })->latest()->limit(5)->get();

        return view('student.sites.index', compact(
            'sites', 'courses',
            'latestApplication', 'announcements'
        ));
    }

    public function show(Site $site)
    {
        $site->load('courses', 'slots.batch');

        $latestApplication = Application::where('student_id', Auth::id())->latest()->first();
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

        return view('student.sites.show', compact(
            'site', 'latestApplication', 'announcements'
        ));
    }
}
