@extends('layouts.student', ['title' => 'Browse OJT Sites', 'activePage' => 'sites'])

@section('widgets')
    <x-student.widgets.getting-started-checklist :completedSteps="$completedSteps ?? []" />
    <x-student.widgets.requirements-progress :submittedCount="0" :totalRequirements="6" />
    <x-student.widgets.application-status :application="$latestApplication ?? null" />
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <form method="GET" action="{{ route('student.sites.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div>
                            <x-input-label for="course" :value="__('Filter by Course')" />
                            <select id="course" class="block mt-1 w-full" name="course">
                                <option value="">All Courses</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>{{ $course->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Allowance</label>
                            <div class="mt-1">
                                <select class="block w-full" name="allowance">
                                    <option value="">All</option>
                                    <option value="true" {{ request('allowance') === 'true' ? 'selected' : '' }}>With Allowance</option>
                                    <option value="false" {{ request('allowance') === 'false' ? 'selected' : '' }}>No Allowance</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Available Slots</label>
                            <div class="mt-1">
                                <select class="block w-full" name="available">
                                    <option value="">All</option>
                                    <option value="true" {{ request('available') === 'true' ? 'selected' : '' }}>Open Slots Only</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Site List -->
            @if ($sites->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($sites as $site)
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg hover:shadow-md transition-shadow">
                            <div class="px-4 py-5">
                                <h3 class="text-lg font-medium text-gray-900">{{ $site->company_name }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $site->address ?? 'Address not listed' }}</p>
                                
                                <div class="mt-3">
                                    @foreach ($site->courses as $course)
                                        <span class="inline-block px-2 py-1 text-xs bg-[#cfe6cf] text-[#004d26] rounded mr-1 mb-1">{{ $course->code }}</span>
                                    @endforeach
                                </div>

                                <div class="mt-4 space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Schedule:</span>
                                        <span class="text-gray-900">{{ $site->schedule ?? '—' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Allowance:</span>
                                        <span class="text-gray-900">
                                            @if ($site->allowance)
                                                PHP {{ number_format($site->allowance_amount ?? 0) }}
                                            @else
                                                None
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    @foreach ($site->slots as $slot)
                                        <div class="text-sm {{ $slot->status === 'full' ? 'text-red-600' : 'text-green-600' }} font-medium">
                                            {{ $slot->status === 'full' ? 'Full' : 'Open' }}: {{ $slot->filled_slots }}/{{ $slot->total_slots }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                                <a href="{{ route('student.sites.show', $site) }}" class="w-full px-4 py-2 bg-[#006633] text-white text-center rounded hover:bg-[#004d26]">View Details</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $sites->links() }}
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No OJT sites match your filters.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
