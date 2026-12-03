<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Post Announcement</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('cdc.announcements.store') }}" class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Create Announcement</h3>
                    <p class="mt-1 text-sm text-gray-600">Post deadlines, orientation schedules, or new partner sites to students.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <x-input-label for="content" :value="__('Content')" />
                        <textarea id="content" class="block mt-1 w-full" name="content" rows="6">{{ old('content') }}</textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <x-input-label for="target_audience" :value="__('Send To')" />
                        <select id="target_audience" class="block mt-1 w-full" name="target_audience" onchange="document.getElementById('course-field').style.display = this.value === 'course' ? 'block' : 'none'">
                            <option value="all" {{ old('target_audience', 'all') === 'all' ? 'selected' : '' }}>All Students</option>
                            <option value="course" {{ old('target_audience') === 'course' ? 'selected' : '' }}>One Course</option>
                        </select>
                        <x-input-error :messages="$errors->get('target_audience')" class="mt-2" />
                    </div>

                    <div id="course-field" class="mt-4" style="display: none;">
                        <x-input-label for="course_id" :value="__('Select Course')" />
                        <select id="course_id" class="block mt-1 w-full" name="course_id">
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('course_id')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <x-input-label for="expires_at" :value="__('Expires At (optional)')" />
                        <x-text-input id="expires_at" class="block mt-1 w-full" type="datetime-local" name="expires_at" :value="old('expires_at')" />
                        <x-input-error :messages="$errors->get('expires_at')" class="mt-2" />
                    </div>
                </div>

                <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                    <a href="{{ route('cdc.announcements.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">Cancel</a>
                    <x-primary-button class="ms-3">
                        Post Announcement
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
