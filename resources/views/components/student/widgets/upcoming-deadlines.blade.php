<!-- Widget: Upcoming Deadlines (always shown) -->
<!-- Accepts: $announcements (collection of Announcement models) -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Upcoming Deadlines</h3>
        <p class="text-xs text-gray-500 mt-1">CDC announcements and reminders</p>
    </div>
    <div class="px-4 py-3">
        @if (!$announcements || $announcements->isEmpty())
            <div class="text-center py-6">
                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-sm text-gray-500">No upcoming deadlines</p>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($announcements as $announcement)
                    <li class="py-3">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-xs font-medium text-[#006633]">{{ $announcement->title }}</h4>
                                <p class="text-xs text-gray-500 mt-0.5">{{ \Illuminate\Support\Str::limit($announcement->content, 80) }}</p>
                            </div>
                            <span class="text-[10px] font-medium
                                       {{ $announcement->target_audience === 'all' ? 'bg-[#e8f2e8] text-[#006633]' : 'bg-[#dbeafe] text-[#1e40af]' }}
                                       px-2 py-0.5 rounded">
                                {{ ucfirst($announcement->target_audience) }}
                            </span>
                        </div>
                        <div class="text-[10px] text-gray-400 mt-1">
                            {{ $announcement->created_at->format('M d, Y') }}
                            @if ($announcement->expires_at)
                                • Expires {{ $announcement->expires_at->format('M d') }}
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
