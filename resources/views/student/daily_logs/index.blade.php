@extends('layouts.student', ['title' => 'Daily Log', 'activePage' => 'daily_logs'])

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
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <!-- Log Entry Form -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Log Your Hours</h3>
                    <p class="mt-1 text-sm text-gray-600">Record your daily OJT hours and tasks.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <form method="POST" action="{{ route('student.daily_logs.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="log_date" :value="__('Date')" />
                            <x-text-input id="log_date" class="block mt-1 w-full" type="date" name="log_date" value="{{ old('log_date', now()->format('Y-m-d')) }}" required />
                            <x-input-error :messages="$errors->get('log_date')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <x-input-label for="time_in" :value="__('Time In')" />
                                <x-text-input id="time_in" class="block mt-1 w-full" type="time" name="time_in" :value="old('time_in')" />
                                <x-input-error :messages="$errors->get('time_in')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="time_out" :value="__('Time Out')" />
                                <x-text-input id="time_out" class="block mt-1 w-full" type="time" name="time_out" :value="old('time_out')" />
                                <x-input-error :messages="$errors->get('time_out')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="hours" :value="__('Hours (auto-calculated)')" />
                            <x-text-input id="hours" class="block mt-1 w-full" type="number" name="hours" step="0.25" min="0" max="24" :value="old('hours')" />
                            <x-input-error :messages="$errors->get('hours')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="category_tags" :value="__('Task Categories')" />
                            <x-text-input id="category_tags" class="block mt-1 w-full" type="text" name="category_tags" :value="old('category_tags')" placeholder="e.g. technical, learning, meeting" />
                            <p class="mt-1 text-xs text-gray-500">Comma-separated tags: technical, learning, clerical, meeting</p>
                            <x-input-error :messages="$errors->get('category_tags')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" class="block mt-1 w-full" name="notes" rows="3">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="photo" :value="__('Photo Evidence (optional)')" />
                            <input id="photo" class="block mt-1 w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-[#e6f0e6] file:text-[#004d26]
                                hover:file:bg-[#cfe6cf]" type="file" name="photo" accept="image/*" />
                            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                Save Log Entry
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Log History -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Log History</h3>
                </div>

                @if ($logs->count())
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categories</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $log->log_date->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $log->time_in ? $log->time_in->format('H:i') : '—' }} - {{ $log->time_out ? $log->time_out->format('H:i') : '—' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $log->hours }} hrs</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $log->category_tags ?? '—' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form method="POST" action="{{ route('student.daily_logs.destroy', $log) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm" onclick="return confirm('Delete this log entry?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $logs->links() }}
                        </div>
                    </div>
                @else
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <p class="text-sm text-gray-500">No daily logs yet. Start by logging your first entry above.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
