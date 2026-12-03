<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Concern;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConcernsController extends Controller
{
    public function index()
    {
        $concerns = Concern::where('student_id', Auth::id())
            ->latest()
            ->paginate(25);

        return view('student.concerns.index', compact('concerns'));
    }

    public function create()
    {
        return view('student.concerns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'is_private' => ['boolean'],
        ]);

        Concern::create([
            'student_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'is_private' => $request->boolean('is_private'),
            'status' => 'received',
        ]);

        return redirect()->route('student.concerns.index')
            ->with('success', 'Concern submitted.');
    }

    public function show(Concern $concern)
    {
        if ($concern->student_id !== Auth::id()) {
            abort(403);
        }
        return view('student.concerns.show', compact('concern'));
    }
}
