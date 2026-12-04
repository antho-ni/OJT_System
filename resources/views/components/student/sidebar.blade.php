<!-- Student Left Sidebar Navigation -->
<!-- Active page is passed via $activePage (e.g. 'dashboard', 'sites', 'placement') -->

<div class="px-4 space-y-1">
    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'dashboard' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 011 1M3 6v9h2V3H3z"></path>
        </svg>
        Dashboard
    </a>

    <!-- Browse Sites -->
    <a href="{{ route('student.sites.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'sites' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        Browse Sites
    </a>

    <!-- My Application -->
    <a href="{{ route('student.applications.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'applications' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        My Application
    </a>

    <!-- My Placement -->
    <a href="{{ route('student.placement.show') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'placement' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2zm0 0a2 2 0 01-2-2V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2z"></path>
        </svg>
        My Placement
    </a>

    <!-- Requirements -->
    <a href="{{ route('student.requirements.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'requirements' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        Requirements
        @if (isset($pendingRequirementsCount) && $pendingRequirementsCount > 0)
            <span class="ml-auto bg-amber-500 text-white px-2 py-0.5 rounded text-xs font-bold animate-pulse">
                {{ $pendingRequirementsCount }}
            </span>
        @endif
    </a>

    <!-- Daily Logs -->
    <a href="{{ route('student.daily_logs.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'daily_logs' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Daily Logs
    </a>

    <!-- Weekly Summary -->
    <a href="{{ route('student.weekly_summary.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'weekly_summary' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        Weekly Summary
    </a>

    <!-- Report Builder -->
    <a href="{{ route('student.report_builder.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'report_builder' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h3.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Report Builder
    </a>

    <!-- Concerns -->
    <a href="{{ route('student.concerns.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              {{ $activePage === 'concerns' ? 'bg-white text-[#006633] shadow-sm' : 'text-[#e8f2e8] hover:bg-[#004d26] hover:text-white' }}
              transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
        </svg>
        Concerns
    </a>
</div>
