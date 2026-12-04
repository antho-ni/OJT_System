<!-- Widget: Reminders (HAS placement only) -->
<!-- Accepts: $hasLogYesterday (bool), $dtrUploadedThisWeek (bool) -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Reminders</h3>
        <p class="text-xs text-gray-500 mt-1">Important items to complete</p>
    </div>
    <div class="px-4 py-3 space-y-3">
        @php
            $hasLogYesterday = $hasLogYesterday ?? false;
            $dtrUploadedThisWeek = $dtrUploadedThisWeek ?? false;
        @endphp

        <!-- Reminder: No log yesterday -->
        <div class="flex items-start gap-3 p-3 rounded bg-{{ $hasLogYesterday ? '#d1fae5' : '#fef3c7' }} border-{{ $hasLogYesterday ? '#a7f3d0' : '#fde68a' }}">
            <div class="w-5 h-5 rounded-full flex items-center justify-center mt-0.5
                       {{ $hasLogYesterday ? 'bg-[#065f46] text-white' : 'bg-[#92400e] text-white' }}">
                {{ $hasLogYesterday ? '&#10003;' : '!' }}
            </div>
            <div>
                <p class="text-sm font-medium {{ $hasLogYesterday ? 'text-[#065f46]' : 'text-[#92400e]' }} mb-0.5">
                    {{ $hasLogYesterday ? 'All caught up' : 'No log for yesterday' }}
                </p>
                <p class="text-xs {{ $hasLogYesterday ? 'text-[#065f46]' : 'text-[#92400e]' }}">
                    {{ $hasLogYesterday ? 'You logged hours yesterday. Keep it up!' : 'Don\'t forget to log your hours for yesterday.' }}
                </p>
            </div>
        </div>

        <!-- Reminder: DTR upload -->
        <div class="flex items-start gap-3 p-3 rounded bg-{{ $dtrUploadedThisWeek ? '#d1fae5' : '#fee2e2' }} border-{{ $dtrUploadedThisWeek ? '#a7f3d0' : '#fecaca' }}">
            <div class="w-5 h-5 rounded-full flex items-center justify-center mt-0.5
                       {{ $dtrUploadedThisWeek ? 'bg-[#065f46] text-white' : 'bg-[#dc2626] text-white' }}">
                {{ $dtrUploadedThisWeek ? '&#10003;' : '!' }}
            </div>
            <div>
                <p class="text-sm font-medium {{ $dtrUploadedThisWeek ? 'text-[#065f46]' : 'text-[#dc2626]' }} mb-0.5">
                    {{ $dtrUploadedThisWeek ? 'DTR uploaded' : 'DTR for this week not uploaded' }}
                </p>
                <p class="text-xs {{ $dtrUploadedThisWeek ? 'text-[#065f46]' : 'text-[#dc2626]' }}">
                    {{ $dtrUploadedThisWeek ? 'Your signed DTR photo has been submitted.' : 'Upload a photo of your signed DTR for CDC verification.' }}
                </p>
            </div>
        </div>

        @if ($hasLogYesterday && $dtrUploadedThisWeek)
            <div class="bg-[#d1fae5] border border-[#a7f3d0] rounded p-3">
                <p class="text-sm text-[#065f46]">&#10003; No outstanding reminders. You're on track!</p>
            </div>
        @endif
    </div>
</div>
