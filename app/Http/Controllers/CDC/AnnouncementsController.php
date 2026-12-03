<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementsController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with('creator', 'course');

        if ($request->filled('target_audience')) {
            $query->where('target_audience', $request->target_audience);
        }

        $announcements = $query->latest()->paginate(25)->withQueryString();
        $courses = Course::orderBy('code')->get();

        return view('cdc.announcements.index', compact('announcements', 'courses'));
    }

    public function create()
    {
        $courses = Course::orderBy('code')->get();
        return view('cdc.announcements.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'target_audience' => ['required', 'in:all,course'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'expires_at' => ['nullable', 'date'],
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_audience' => $validated['target_audience'],
            'course_id' => $validated['target_audience'] === 'course' ? $validated['course_id'] : null,
            'created_by' => Auth::id(),
            'expires_at' => $validated['expires_at'],
        ]);

        return redirect()->route('cdc.announcements.index')
            ->with('success', 'Announcement posted.');
    }

    public function edit(Announcement $announcement)
    {
        $courses = Course::orderBy('code')->get();
        return view('cdc.announcements.edit', compact('announcement', 'courses'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'target_audience' => ['required', 'in:all,course'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_audience' => $validated['target_audience'],
            'course_id' => $validated['target_audience'] === 'course' ? $validated['course_id'] : null,
            'expires_at' => $validated['expires_at'],
        ]);

        return redirect()->route('cdc.announcements.index')
            ->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }
}
