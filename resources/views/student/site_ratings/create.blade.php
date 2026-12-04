@extends('layouts.student', ['title' => 'Rate Your OJT Site', 'activePage' => 'sites'])

@section('widgets')
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">{{ $site->company_name }}</h3>
                    <p class="mt-1 text-sm text-gray-600">Help future students by rating your OJT experience.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <form method="POST" action="{{ route('student.sites.rate', $site) }}">
                        @csrf

                        <div class="space-y-6">
                            <div>
                                <x-input-label for="tasks_rating" :value="__('Tasks Relevance (1-5)')" />
                                <div class="flex items-center gap-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio" name="tasks_rating" id="tasks_{{ $i }}" value="{{ $i }}" class="accent-[#006633] h-4 w-4" required {{ old('tasks_rating') == $i ? 'checked' : '' }}>
                                        <label for="tasks_{{ $i }}" class="text-sm text-[#004d26]">{{ $i }}</label>
                                    @endfor
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Were the tasks relevant to your course?</p>
                            </div>

                            <div>
                                <x-input-label for="guidance_rating" :value="__('Supervisor Guidance (1-5)')" />
                                <div class="flex items-center gap-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio" name="guidance_rating" id="guidance_{{ $i }}" value="{{ $i }}" class="accent-[#006633] h-4 w-4" required {{ old('guidance_rating') == $i ? 'checked' : '' }}>
                                        <label for="guidance_{{ $i }}" class="text-sm text-[#004d26]">{{ $i }}</label>
                                    @endfor
                                </div>
                                <p class="mt-1 text-xs text-gray-500">How was the guidance and mentorship?</p>
                            </div>

                            <div>
                                <x-input-label for="allowance_rating" :value="__('Allowance (1-5)')" />
                                <div class="flex items-center gap-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio" name="allowance_rating" id="allowance_{{ $i }}" value="{{ $i }}" class="accent-[#006633] h-4 w-4" required {{ old('allowance_rating') == $i ? 'checked' : '' }}>
                                        <label for="allowance_{{ $i }}" class="text-sm text-[#004d26]">{{ $i }}</label>
                                    @endfor
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Was the allowance fair and on time?</p>
                            </div>

                            <div>
                                <x-input-label for="comment" :value="__('Additional Comments (optional)')" />
                                <textarea id="comment" class="block mt-1 w-full" name="comment" rows="4">{{ old('comment') }}</textarea>
                                <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-4">
                            <x-primary-button>Submit Rating</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
