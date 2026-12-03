<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Concern #{{ $concern->id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">Title</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $concern->title }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Student</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $concern->student->first_name }} {{ $concern->student->last_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Student Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $concern->student->student_number }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $concern->description }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $concern->is_private ? 'Private Note' : 'Concern (sent to CDC)' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="px-2 py-1 text-xs font-medium @switch($concern->status)
                                    @case('received') bg-[#fef3c7] text-[#92400e] @break
                                    @case('being_handled') bg-[#dbeafe] text-[#1e40af] @break
                                    @case('resolved') bg-[#d1fae5] text-[#065f46] @break
                                    @default bg-gray-100 text-gray-700 @endswitch rounded">
                                    {{ ucfirst($concern->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Reported</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $concern->created_at->format('M d, Y h:i A') }}</dd>
                        </div>
                        @if ($concern->resolved_at)
                            <div>
                                <dt class="text-sm font-medium text-[#004d26]">Resolved</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $concern->resolved_at->format('M d, Y h:i A') }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- CDC Response -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">CDC Response</h3>
                </div>
                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <form method="POST" action="{{ route('cdc.concerns.update', $concern) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" class="block mt-1 w-full" name="status">
                                <option value="received" {{ $concern->status === 'received' ? 'selected' : '' }}>Received</option>
                                <option value="being_handled" {{ $concern->status === 'being_handled' ? 'selected' : '' }}>Being Handled</option>
                                <option value="resolved" {{ $concern->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="response" :value="__('Response / Resolution Notes')" />
                            <textarea id="response" class="block mt-1 w-full" name="response" rows="4">{{ old('response', $concern->response) }}</textarea>
                            <x-input-error :messages="$errors->get('response')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>Update Concern</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('cdc.concerns.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">← Back to concerns</a>
            </div>
        </div>
    </div>
</x-app-layout>
