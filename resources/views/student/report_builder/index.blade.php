@extends('layouts.student', ['title' => 'Report Builder', 'activePage' => 'report_builder'])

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
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Draft Narrative Report</h3>
                    <p class="mt-1 text-sm text-gray-600">Turn your daily logs into a draft report. Write your reflections below.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Company</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->site->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Required Hours</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->required_hours }} hrs</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Hours Logged</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $totalHours ?? 0 }} hrs</dd>
                        </div>
                    </div>

                    <form class="space-y-6 mt-6">
                        <div>
                            <x-input-label for="introduction" :value="__('Introduction')" />
                            <textarea id="introduction" class="block mt-1 w-full" name="introduction" rows="4" placeholder="Describe the company, your role, and the OJT period...">{{ old('introduction') }}</textarea>
                            <x-input-error :messages="$errors->get('introduction')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="tasks" :value="__('Tasks Performed')" />
                            <textarea id="tasks" class="block mt-1 w-full" name="tasks" rows="4" placeholder="Summarize the tasks you performed during OJT...">{{ old('tasks') }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">Auto-suggested from your logs: {{ implode(', ', array_keys($taskCategories ?? [])) }}</p>
                            <x-input-error :messages="$errors->get('tasks')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="skills" :value="__('Skills Gained')" />
                            <textarea id="skills" class="block mt-1 w-full" name="skills" rows="4" placeholder="What technical and soft skills did you develop?...">{{ old('skills') }}</textarea>
                            <x-input-error :messages="$errors->get('skills')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="challenges" :value="__('Challenges')" />
                            <textarea id="challenges" class="block mt-1 w-full" name="challenges" rows="4" placeholder="What challenges did you face and how did you overcome them?...">{{ old('challenges') }}</textarea>
                            <x-input-error :messages="$errors->get('challenges')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="conclusion" :value="__('Conclusion')" />
                            <textarea id="conclusion" class="block mt-1 w-full" name="conclusion" rows="4" placeholder="Your overall experience and recommendations...">{{ old('conclusion') }}</textarea>
                            <x-input-error :messages="$errors->get('conclusion')" class="mt-2" />
                        </div>

                        <div class="flex justify-end">
                            <button type="button" class="px-6 py-3 bg-[#006633] text-white rounded hover:bg-[#004d26]">
                                Export to PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Weekly Log Reference -->
            @if ($logs->count())
                <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">Weekly Log Reference</h3>
                        <p class="mt-1 text-sm text-gray-600">Your logged hours organized by week.</p>
                    </div>
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Week Starting</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Days</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Hours</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Categories</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @php
                                    $weekly = [];
                                    foreach ($logs as $log) {
                                        $weekKey = $log->log_date->startOfWeek()->format('Y-m-d');
                                        if (!isset($weekly[$weekKey])) {
                                            $weekly[$weekKey] = ['days' => 0, 'hours' => 0, 'tags' => []];
                                        }
                                        $weekly[$weekKey]['days']++;
                                        $weekly[$weekKey]['hours'] += (float) $log->hours;
                                        if ($log->category_tags) {
                                            foreach (explode(',', $log->category_tags) as $tag) {
                                                $weekly[$weekKey]['tags'][] = trim($tag);
                                            }
                                        }
                                    }
                                @endphp
                                @foreach ($weekly as $weekStart => $data)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($weekStart)->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $data['days'] }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ number_format($data['hours'], 2) }} hrs</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ implode(', ', array_unique($data['tags'])) ?? '—' }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
