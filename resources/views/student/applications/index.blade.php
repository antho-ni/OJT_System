@extends('layouts.student', ['title' => 'My Applications', 'activePage' => 'applications'])

@section('widgets')
    <x-student.widgets.getting-started-checklist :completedSteps="$completedSteps ?? []" />
    <x-student.widgets.requirements-progress :submittedCount="0" :totalRequirements="6" />
    <x-student.widgets.application-status :application="$latestApplication ?? null" />
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($applications->count())
                <table class="min-w-full divide-y divide-gray-200 bg-white shadow overflow-hidden sm:rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Site</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Batch</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Applied</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($applications as $app)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $app->site->company_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $app->batch->term }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium @switch($app->status)
                                        @case('applied') bg-[#e6f0e6] text-[#004d26] @break
                                        @case('approved') bg-[#cfe6cf] text-[#006633] @break
                                        @case('rejected') bg-[#fee2e2] text-[#dc2626] @break
                                        @default bg-gray-100 text-gray-700 @endswitch rounded">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $app->created_at->format('M d, Y') }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $applications->links() }}
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">You haven't applied to any OJT sites yet.</p>
                    <a href="{{ route('student.sites.index') }}" class="mt-4 inline-block px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Browse Sites</a>
                </div>
            @endif
        </div>
    </div>
@endsection
