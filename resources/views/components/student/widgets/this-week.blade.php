<!-- Widget: This Week (HAS placement only) -->
<!-- Accepts: $hoursThisWeek (float) -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">This Week</h3>
        <p class="text-xs text-gray-500 mt-1">Hours logged this week</p>
    </div>
    <div class="px-4 py-3">
        @php
            $hoursThisWeek = $hoursThisWeek ?? 0;
        @endphp

        <div class="text-center">
            <div class="text-3xl font-bold text-[#006633]">{{ number_format($hoursThisWeek, 1) }}</div>
            <div class="text-xs text-gray-500 mt-1">hours logged</div>
        </div>

        <div class="mt-4 border-t border-gray-100 pt-4">
            <div class="flex justify-between text-xs mb-2">
                <span class="text-gray-600">Mon - Sun</span>
                <span class="text-gray-600">{{ now()->startOfWeek()->format('M d') }} - {{ now()->endOfWeek()->format('M d') }}</span>
            </div>
            <div class="flex items-end justify-between gap-2 h-16">
                @php
                    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                    $dayHours = [0.5, 1.2, 0.8, 1.0, 0.6, 0, 0]; // placeholder data
                    $maxHours = max($dayHours);
                @endphp
                @foreach ($days as $index => $day)
                    <div class="flex-1 flex flex-col items-center justify-end">
                        <span class="text-[10px] text-gray-400 mb-1">{{ $day }}</span>
                        <div class="w-full bg-gray-100 rounded-t" style="height: {{ $dayHours[$index] > 0 ? round(($dayHours[$index] / $maxHours) * 60) : 20 }}%; background-color: {{ $dayHours[$index] > 0 ? '#006633' : '#e2e8f0' }}"></div>
                        <span class="text-[10px] text-gray-500 mt-1">{{ $dayHours[$index] }}h</span>
                    </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 text-center mt-2">
                *Bar heights are approximate based on logged hours
            </p>
        </div>
    </div>
</div>
