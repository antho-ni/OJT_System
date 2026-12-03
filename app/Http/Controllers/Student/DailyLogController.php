<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DailyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyLogController extends Controller
{
    public function index()
    {
        $logs = DailyLog::where('student_id', Auth::id())
            ->orderBy('log_date', 'desc')
            ->paginate(25);

        return view('student.daily_logs.index', compact('logs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'log_date' => ['required', 'date'],
            'time_in' => ['nullable', 'date_format:H:i'],
            'time_out' => ['nullable', 'date_format:H:i', 'after:time_in'],
            'hours' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'category_tags' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $hours = $validated['hours'] ?? 0;
        if ($request->has(['time_in', 'time_out']) && $validated['time_in'] && $validated['time_out']) {
            $in = \Carbon\Carbon::parse($validated['time_in']);
            $out = \Carbon\Carbon::parse($validated['time_out']);
            $hours = $out->diffInMinutes($in) / 60;
        }

        $data = [
            'student_id' => Auth::id(),
            'log_date' => $validated['log_date'],
            'time_in' => $validated['time_in'] ?? null,
            'time_out' => $validated['time_out'] ?? null,
            'hours' => round($hours, 2),
            'category_tags' => $validated['category_tags'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_offline' => false,
        ];

        if ($request->hasFile('photo')) {
            $data['photo_url'] = $request->file('photo')->store('daily_logs', 'public');
        }

        DailyLog::updateOrCreate(
            ['student_id' => Auth::id(), 'log_date' => $validated['log_date']],
            $data
        );

        return redirect()->route('student.daily_logs.index')
            ->with('success', 'Daily log saved.');
    }

    public function update(Request $request, DailyLog $log)
    {
        if ($log->student_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'time_in' => ['nullable', 'date_format:H:i'],
            'time_out' => ['nullable', 'date_format:H:i', 'after:time_in'],
            'hours' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'category_tags' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $hours = $validated['hours'] ?? $log->hours;
        if ($request->has(['time_in', 'time_out']) && $validated['time_in'] && $validated['time_out']) {
            $in = \Carbon\Carbon::parse($validated['time_in']);
            $out = \Carbon\Carbon::parse($validated['time_out']);
            $hours = $out->diffInMinutes($in) / 60;
        }

        $log->update([
            'time_in' => $validated['time_in'] ?? $log->time_in,
            'time_out' => $validated['time_out'] ?? $log->time_out,
            'hours' => round($hours, 2),
            'category_tags' => $validated['category_tags'] ?? $log->category_tags,
            'notes' => $validated['notes'] ?? $log->notes,
        ]);

        return redirect()->route('student.daily_logs.index')
            ->with('success', 'Daily log updated.');
    }

    public function destroy(DailyLog $log)
    {
        if ($log->student_id !== Auth::id()) {
            abort(403);
        }
        $log->delete();

        return redirect()->route('student.daily_logs.index')
            ->with('success', 'Daily log deleted.');
    }
}
