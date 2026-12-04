@extends('layouts.student', ['title' => 'Concern #{{ $concern->id }}', 'activePage' => 'concerns'])

@section('widgets')
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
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
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $concern->description }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Submitted</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $concern->created_at->format('M d, Y h:i A') }}</dd>
                        </div>
                        @if ($concern->status === 'resolved')
                            <div>
                                <dt class="text-sm font-medium text-[#004d26]">Resolved</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $concern->resolved_at->format('M d, Y h:i A') }}</dd>
                            </div>
                        @endif
                        @if ($concern->response)
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-[#004d26]">CDC Response</dt>
                                <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $concern->response }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('student.concerns.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">← Back to concerns</a>
            </div>
        </div>
    </div>
@endsection
