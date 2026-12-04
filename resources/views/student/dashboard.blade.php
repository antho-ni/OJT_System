@extends('layouts.student', ['title' => 'Student Dashboard', 'activePage' => 'dashboard'])

@section('widgets')
    @php
        // Widget data
        $placementExists = $placement !== null;
        $submittedRequirementsCount = 0; // placeholder until real query is connected
        $totalRequirements = 6; // placeholder: connect to real requirements table
        $completedSteps = []; // placeholder: mark steps as done as student progresses
    @endphp

    @if ($placementExists)
        <!-- HAS PLACEMENT WIDGETS -->
        <x-student.widgets.hours-progress
            :placement="$placement"
            :totalHours="$totalHours"
        />

        <x-student.widgets.log-today />

        <x-student.widgets.this-week
            :hoursThisWeek="$hoursThisWeek"
        />

        <x-student.widgets.reminders
            :hasLogYesterday="$hasLogYesterday"
            :dtrUploadedThisWeek="$dtrUploadedThisWeek"
        />
    @else
        <!-- NO PLACEMENT WIDGETS -->
        <x-student.widgets.getting-started-checklist
            :completedSteps="$completedSteps"
        />

        <x-student.widgets.requirements-progress
            :submittedCount="$submittedRequirementsCount"
            :totalRequirements="$totalRequirements"
        />

        <x-student.widgets.application-status
            :application="$latestApplication"
        />
    @endif

    <!-- Always shown -->
    <x-student.widgets.upcoming-deadlines
        :announcements="$announcements"
    />

    <x-student.widgets.contact-cdc />
@endsection

@section('content')

    <!-- Placement Card -->
    @if ($placement)
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg font-medium text-gray-900">My Placement</h3>
                <p class="mt-1 text-sm text-gray-600">Your current OJT assignment.</p>
            </div>
            <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Company</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $placement->site->company_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Required Hours</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $placement->required_hours }} hrs</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="px-2 py-1 text-xs font-medium bg-[#cfe6cf] text-[#006633] rounded">
                                {{ ucfirst($placement->status) }}
                            </span>
                        </dd>
                    </div>
                </div>
                <div class="mt-4">
                    <dt class="text-sm font-medium text-gray-500">Hours Progress</dt>
                    <div class="w-full bg-gray-200 rounded-full h-4 mt-1">
                        <div class="bg-[#006633] h-4 rounded-full" style="width: {{ min(($totalHours / max($placement->required_hours, 1)) * 100, 100) }}%"></div>
                    </div>
                    <div class="text-sm text-gray-500 mt-1">{{ $totalHours }} / {{ $placement->required_hours }} hours logged</div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-medium text-yellow-800">No Placement Yet</h3>
            <p class="mt-1 text-sm text-yellow-700">You haven't been placed at an OJT site yet. Browse available sites and apply.</p>
            <a href="{{ route('student.sites.index') }}" class="mt-4 inline-block px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Browse Sites</a>
        </div>
    @endif

    <!-- Announcements Card -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium text-gray-900">Announcements</h3>
            <p class="mt-1 text-sm text-gray-600">Updates from the CDC.</p>
        </div>
        <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
            @if ($announcements->count())
                @foreach ($announcements as $announcement)
                    <div class="mb-4 last:mb-0">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">{{ $announcement->title }}</h4>
                                <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($announcement->content, 150) }}</p>
                            </div>
                            <span class="text-xs font-medium @switch($announcement->target_audience)
                                @case('all') bg-[#e8f2e8] text-[#004d26] @break
                                @default bg-[#cfe6cf] text-[#006633] @endswitch rounded px-2 py-1">
                                {{ ucfirst($announcement->target_audience) }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $announcement->createdBy->first_name }} {{ $announcement->createdBy->last_name }} • {{ $announcement->created_at->format('M d, Y') }}
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-sm text-gray-500">No announcements at this time.</p>
            @endif
        </div>
    </div>

    <!-- Recent Activity Card -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
            <p class="mt-1 text-sm text-gray-600">Your latest daily logs.</p>
        </div>
        <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
            @if ($lastLog)
                <div class="text-sm">
                    <div class="text-gray-900">{{ $lastLog->log_date->format('M d, Y') }}</div>
                    <div class="text-gray-500">{{ $lastLog->hours }} hours logged</div>
                    @if ($lastLog->category_tags)
                        <div class="text-gray-500 mt-1">{{ $lastLog->category_tags }}</div>
                    @endif
                </div>
            @else
                <div class="text-sm text-gray-500">No daily logs yet. Start logging your hours.</div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6">
        <a href="{{ route('student.daily_logs.index') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">View All Daily Logs</a>
        <a href="{{ route('student.sites.index') }}" class="ml-3 px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Browse Sites</a>
    </div>

@endsection
