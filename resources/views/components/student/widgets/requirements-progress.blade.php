<!-- Widget: Requirements Progress (NO placement only) -->
<!-- Accepts: $submittedCount, $totalRequirements -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Requirements Progress</h3>
        <p class="text-xs text-gray-500 mt-1">Documents submitted for OJT</p>
    </div>
    <div class="px-4 py-3">
        @php
            $submittedCount = $submittedCount ?? 0;
            $totalRequirements = $totalRequirements ?? 6;
            $percent = $totalRequirements > 0 ? round(($submittedCount / $totalRequirements) * 100) : 0;
        @endphp

        <!-- Empty state when no requirements exist yet -->
        @if ($totalRequirements === 0)
            <div class="text-center py-6">
                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-sm text-gray-500">No requirements defined yet</p>
                <a href="{{ route('student.requirements.index') }}"
                   class="text-xs text-[#006633] hover:text-[#004d26] font-medium mt-2 inline-block">View requirements</a>
            </div>
        @else
            <div class="flex justify-between text-xs mb-2">
                <span class="text-gray-600">{{ $submittedCount }} of {{ $totalRequirements }} submitted</span>
                <span class="text-sm font-semibold text-[#006633]">{{ $percent }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2 mb-3">
                <div class="bg-[#006633] h-2 rounded-full" style="width: {{ $percent }}%"></div>
            </div>
            <p class="text-xs text-gray-500 text-center">
                Upload endorsement letter, MOA, medical certificate, clearances, and consent form.
            </p>
            <div class="text-center mt-3">
                <a href="{{ route('student.requirements.index') }}"
                   class="w-full py-2 px-4 bg-[#006633] text-white rounded text-sm font-medium hover:bg-[#004d26] transition-colors">
                    Go to Requirements
                </a>
            </div>
        @endif
    </div>
</div>
