@extends('layouts.student', ['title' => 'Weekly Summary', 'activePage' => 'weekly_summary'])

@section('widgets')
    @if ($placement ?? null)
        <x-student.widgets.hours-progress :placement="$placement" :totalHours="$totalHours ?? 0" />
        <x-student.widgets.log-today />
        <x-student.widgets.this-week :hoursThisWeek="$hoursThisWeek ?? 0" />
        <x-student.widgets.reminders :hasLogYesterday="$hasLogYesterday ?? false" :dtrUploadedThisWeek="$dtrUploadedThisWeek ?? false" />
    @else
        <x-student.widgets.getting-started-checklist :completedSteps="$completedSteps ?? []" />
        <x-student.widgets.requirements-progress :submittedCount="0" :totalRequirements="6" />
        <x-student.widgets.application-status :application="$latestApplication ?? null" />
    @endif
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Week Navigation -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <a href="{{ route('student.weekly_summary.index', ['start' => $prevWeek]) }}" class="text-[#006633] hover:text-[#004d26]">← Previous Week</a>
                    <span class="ml-4 text-sm font-medium text-[#004d26]">{{ $weekStart->format('M d, Y') }} - {{ $weekEnd->format('M d, Y') }}</span>
                    <a href="{{ route('student.weekly_summary.index', ['start' => $nextWeek]) }}" class="text-[#006633] hover:text-[#004d26]">Next Week →</a>
                </div>
                <a href="{{ route('student.daily_logs.index') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Log Daily Hours</a>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-8">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-[#004d26]">Total Hours</div>
                    <div class="text-3xl font-semibold text-gray-900 mt-1">{{ number_format($totalHours, 2) }} hrs</div>
                </div>
                <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-[#004d26]">Days Logged</div>
                    <div class="text-3xl font-semibold text-gray-900 mt-1">{{ $daysLogged }} days</div>
                </div>
                <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-[#004d26]">Task Categories</div>
                    <div class="text-3xl font-semibold text-gray-900 mt-1">{{ count($taskMix) }}</div>
                </div>
            </div>

            <!-- Task Mix Chart -->
            @if ($taskMix->isNotEmpty())
                <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">Task Mix by Category</h3>
                        <p class="mt-1 text-sm text-gray-600">Hours spent on each task category this week.</p>
                    </div>
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Hours</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Share</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @php $total = $taskMix->sum(); @endphp
                                @foreach ($taskMix as $category => $hours)
                                    @php $share = $total > 0 ? round(($hours / $total) * 100, 1) : 0; @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ ucfirst($category) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ number_format($hours, 2) }} hrs</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-[#006633] h-2 rounded-full" style="width: {{ $share }}%"></div>
                                            </div>
                                            <div class="text-xs text-[#004d26] mt-1">{{ $share }}%</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Daily Logs -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Daily Logs</h3>
                </div>
                @if ($logs->count())
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Hours</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Categories</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $log->log_date->format('M d, D') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $log->hours }} hrs</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $log->category_tags ?? '—' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ $log->notes ?? '—' }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6 text-center">
                        <p class="text-sm text-gray-500">No daily logs for this week.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
