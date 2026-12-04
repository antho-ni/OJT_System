@extends('layouts.student', ['title' => 'Report a Concern', 'activePage' => 'concerns'])

@section('widgets')
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('student.concerns.store') }}" class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Submit a Concern</h3>
                    <p class="mt-1 text-sm text-gray-600">Report an issue to the CDC, or keep a private note for yourself.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" class="block mt-1 w-full" name="description" rows="6" placeholder="Describe the issue..."></textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center">
                            <input id="is_private" name="is_private" type="checkbox" class="h-4 w-4 text-[#006633] rounded focus:ring-[#006633]" {{ old('is_private') ? 'checked' : '' }}>
                            <x-input-label for="is_private" :value="__('Keep this as a private note (not sent to CDC)')" class="ml-2" />
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Private notes are visible only to you. Concerns sent to CDC will appear in their queue.</p>
                    </div>
                </div>

                <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                    <a href="{{ route('student.concerns.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">Cancel</a>
                    <x-primary-button class="ms-3">
                        {{ old('is_private') ? 'Save Note' : 'Submit Concern' }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
@endsection
