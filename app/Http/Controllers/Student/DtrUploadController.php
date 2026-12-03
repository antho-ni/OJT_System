<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DtrUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DtrUploadController extends Controller
{
    public function index()
    {
        $uploads = DtrUpload::where('student_id', Auth::id())
            ->latest()
            ->paginate(25);

        return view('student.dtr_uploads.index', compact('uploads'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'week_start' => ['required', 'date'],
            'week_end' => ['required', 'date', 'after_or_equal:week_start'],
            'photo' => ['required', 'image', 'max:5120'], // 5MB max
        ]);

        $path = $request->file('photo')->store('dtr_uploads/' . Auth::id(), 'public');

        DtrUpload::updateOrCreate(
            ['student_id' => Auth::id(), 'week_start' => $validated['week_start']],
            [
                'week_end' => $validated['week_end'],
                'photo_url' => $path,
                'status' => 'pending',
            ]
        );

        return back()->with('success', 'DTR uploaded for CDC verification.');
    }
}
