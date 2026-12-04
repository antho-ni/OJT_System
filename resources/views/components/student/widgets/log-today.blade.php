<!-- Widget: Log Today (HAS placement only) -->
<!-- Accepts: none -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Log Today</h3>
        <p class="text-xs text-gray-500 mt-1">Record your daily OJT hours</p>
    </div>
    <div class="px-4 py-3">
        <div class="text-center py-4">
            <svg class="w-10 h-10 text-[#006633] mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-sm font-medium text-gray-900 mb-1">No log for today yet</p>
            <p class="text-xs text-gray-500 mb-3">Clock in and out to track your hours</p>
            <a href="{{ route('student.daily_logs.index') }}"
               class="w-full py-2.5 px-4 bg-[#006633] text-white rounded text-sm font-medium hover:bg-[#004d26] transition-colors">
                + Create Daily Log
            </a>
        </div>
    </div>
</div>
