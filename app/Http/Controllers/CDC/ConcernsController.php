<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\Concern;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConcernsController extends Controller
{
    public function index(Request $request)
    {
        $query = Concern::with('student');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $concerns = $query->latest()->paginate(25)->withQueryString();
        $statuses = ['received', 'being_handled', 'resolved'];

        return view('cdc.concerns.index', compact('concerns', 'statuses'));
    }

    public function show(Concern $concern)
    {
        $concern->load('student');
        return view('cdc.concerns.show', compact('concern'));
    }

    public function update(Request $request, Concern $concern)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:received,being_handled,resolved'],
            'response' => ['nullable', 'string'],
        ]);

        $concern->update([
            'status' => $validated['status'],
            'response' => $validated['response'],
            'resolved_at' => $validated['status'] === 'resolved' ? now() : null,
        ]);

        return back()->with('success', 'Concern updated.');
    }

    public function destroy(Concern $concern)
    {
        $concern->delete();
        return back()->with('success', 'Concern deleted.');
    }
}
