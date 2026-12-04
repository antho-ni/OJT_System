<!-- Widget: Application Status (NO placement only) -->
<!-- Accepts: $application (Application model or null) -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Application Status</h3>
        <p class="text-xs text-gray-500 mt-1">Your OJT application</p>
    </div>
    <div class="px-4 py-3">
        @if (!$application)
            <div class="text-center py-6">
                <svg class="w-8 h-8 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-sm text-gray-500">No applications yet</p>
                <a href="{{ route('student.sites.index') }}"
                   class="mt-2 inline-block px-4 py-2 bg-[#006633] text-white rounded text-sm font-medium hover:bg-[#004d26] transition-colors">
                    Browse Sites
                </a>
            </div>
        @else
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm text-gray-900">{{ $application->site->company_name }}</span>
                <span class="text-xs font-bold
                       {{ $application->status === 'approved' ? 'bg-[#d1fae5] text-[#065f46]' : ($application->status === 'rejected' ? 'bg-[#fee2e2] text-[#dc2626]' : 'bg-[#fef3c7] text-[#92400e]') }}
                       px-2 py-1 rounded">
                    {{ ucfirst($application->status) }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mb-3">
                {{ $application->batch->term ?? 'Term not set' }} •
                Applied {{ $application->created_at->format('M d, Y') }}
            </p>

            @if ($application->status === 'applied')
                <div class="bg-amber-50 border border-amber-100 rounded p-3">
                    <p class="text-xs text-amber-700">Your application is under review by the CDC.</p>
                </div>
            @elseif ($application->status === 'approved')
                <div class="bg-green-50 border border-green-100 rounded p-3">
                    <p class="text-xs text-green-700">Approved! Check your placement for details.</p>
                    <a href="{{ route('student.placement.show') }}"
                       class="mt-2 block text-center text-xs text-[#006633] hover:text-[#004d26] font-medium">View Placement</a>
                </div>
            @elseif ($application->status === 'rejected')
                <div class="bg-red-50 border border-red-100 rounded p-3">
                    <p class="text-xs text-red-700">Application was rejected. You may apply to another site.</p>
                </div>
            @endif
        @endif
    </div>
</div>
