<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Application #{{ $application->id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">Student</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $application->student->first_name }} {{ $application->student->last_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Student Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $application->student->student_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Course</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $application->student->course }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">OJT Site</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $application->site->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Batch</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $application->batch->term }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="px-2 py-1 text-xs font-medium @switch($application->status)
                                    @case('applied') bg-[#e6f0e6] text-[#004d26] @break
                                    @case('approved') bg-[#cfe6cf] text-[#006633] @break
                                    @case('rejected') bg-[#fee2e2] text-[#dc2626] @break
                                    @default bg-gray-100 text-gray-700 @endswitch rounded">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Applied At</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $application->created_at->format('M d, Y h:i A') }}</dd>
                        </div>
                        @if ($application->reviewed_at)
                            <div>
                                <dt class="text-sm font-medium text-[#004d26]">Reviewed At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $application->reviewed_at->format('M d, Y h:i A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-[#004d26]">Reviewed By</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $application->reviewedBy->first_name }} {{ $application->reviewedBy->last_name }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('cdc.applications.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">← Back to applications</a>
            </div>
        </div>
    </div>
</x-app-layout>
