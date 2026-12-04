@extends('layouts.student', ['title' => 'DTR Upload', 'activePage' => 'daily_logs'])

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
            <!-- Upload Form -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Upload Signed DTR</h3>
                    <p class="mt-1 text-sm text-gray-600">Upload a photo of your signed Daily Time Record (DTR) for CDC verification.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <form method="POST" action="{{ route('student.dtr_uploads.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="week_start" :value="__('Week Start Date')" />
                            <x-text-input id="week_start" class="block mt-1 w-full" type="date" name="week_start" required />
                            <x-input-error :messages="$errors->get('week_start')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="week_end" :value="__('Week End Date')" />
                            <x-text-input id="week_end" class="block mt-1 w-full" type="date" name="week_end" required />
                            <x-input-error :messages="$errors->get('week_end')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="photo" :value="__('DTR Photo (signed)')" />
                            <input id="photo" class="block mt-1 w-full text-sm text-[#004d26]
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-[#e6f0e6] file:text-[#006633]
                                hover:file:bg-[#cfe6cf]" type="file" name="photo" accept="image/*" required />
                            <p class="mt-1 text-xs text-gray-500">Photo of your signed DTR (JPG, PNG, max 5MB)</p>
                            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                Upload for Verification
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Upload History -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Upload History</h3>
                </div>

                @if ($uploads->count())
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Week</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Photo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Submitted</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($uploads as $upload)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $upload->week_start->format('M d') }} - {{ $upload->week_end->format('M d') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ Storage::url($upload->photo_url) }}" class="text-[#006633] hover:text-[#004d26] text-sm underline">View Photo</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-medium @switch($upload->status)
                                                @case('pending') bg-[#fef3c7] text-[#92400e] @break
                                                @case('verified') bg-[#d1fae5] text-[#065f46] @break
                                                @case('rejected') bg-[#fee2e2] text-[#dc2626] @break
                                                @default bg-gray-100 text-gray-700 @endswitch rounded">
                                                {{ ucfirst($upload->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $upload->created_at->format('M d, Y') }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $uploads->links() }}
                        </div>
                    </div>
                @else
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <p class="text-sm text-gray-500">No DTR uploads yet. Upload your first DTR above.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
