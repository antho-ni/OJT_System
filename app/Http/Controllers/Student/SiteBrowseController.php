<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\Course;

class SiteBrowseController extends Controller
{
    public function index()
    {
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

        return view('student.sites.index', compact('sites', 'courses'));
    }

    public function show(Site $site)
    {
        $site->load('courses', 'slots.batch');
        return view('student.sites.show', compact('site'));
    }
}
