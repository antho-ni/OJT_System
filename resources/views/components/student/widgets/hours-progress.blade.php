<!-- Widget: Hours Progress (HAS placement only) -->
<!-- Accepts: $placement (Placement model), $totalHours (float), $requiredHours (int) -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Hours Progress</h3>
        <p class="text-xs text-gray-500 mt-1">OJT hours completed vs required</p>
    </div>
    <div class="px-4 py-3">
        @php
            $placement = $placement ?? null;
            $totalHours = $totalHours ?? 0;
            $requiredHours = $placement ? $placement->required_hours : 0;
            $percent = $requiredHours > 0 ? min(round(($totalHours / $requiredHours) * 100), 100) : 0;
        @endphp

        <div class="flex justify-between text-sm mb-2">
            <span class="text-gray-600">{{ number_format($totalHours, 1) }} hrs</span>
            <span class="text-gray-600">{{ $requiredHours }} hrs required</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-3">
            <div class="bg-[#006633] h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
        </div>

        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-gray-500">Progress</span>
            <span class="text-xs font-bold text-[#006633]">{{ $percent }}%</span>
        </div>

        <!-- Estimated finish date -->
        @if ($totalHours > 0 && $requiredHours > 0 && $percent < 100)
            @php
                $hoursRemaining = $requiredHours - $totalHours;
                $logsThisWeek = \App\Models\DailyLog::where('student_id', Auth::id())
                    ->whereBetween('log_date', [now()->startOfWeek(), now()->endOfWeek()])
                    ->sum('hours');
                $weeksNeeded = $logsThisWeek > 0 ? ceil($hoursRemaining / ($logsThisWeek / 7)) : null;
                $finishDate = $weeksNeeded ? now()->addWeeks($weeksNeeded)->format('M d, Y') : '—';
            @endphp
            <div class="bg-[#f0f5f0] rounded p-2">
                <p class="text-xs text-gray-600">Estimated finish at current pace:</p>
                <p class="text-sm font-semibold text-[#006633]">{{ $finishDate }}</p>
            </div>
        @elseif ($percent >= 100)
            <div class="bg-[#d1fae5] border border-[#a7f3d0] rounded p-2">
                <p class="text-xs text-[#065f46]">&#10003; Hours requirement completed!</p>
            </div>
        @else
            <div class="bg-gray-100 rounded p-2">
                <p class="text-xs text-gray-500">Start logging hours to see your progress.</p>
            </div>
        @endif
    </div>
</div>
