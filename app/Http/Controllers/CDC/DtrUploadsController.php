<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\DtrUpload;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DtrUploadsController extends Controller
{
    public function index(Request $request)
    {
        $query = DtrUpload::with('student');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        $uploads = $query->latest()->paginate(25)->withQueryString();
        $students = User::where('role', 'student')->where('is_active', true)->get();
        $statuses = ['pending', 'verified', 'rejected'];

        return view('cdc.dtr_uploads.index', compact('uploads', 'students', 'statuses'));
    }

    public function verify(Request $request, DtrUpload $upload)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected'],
            'notes' => ['nullable', 'string'],
        ]);

        $upload->update([
            'status' => $validated['status'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'DTR ' . $validated['status'] . '.');
    }
}
