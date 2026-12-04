@extends('layouts.student', ['title' => 'My Concerns', 'activePage' => 'concerns'])

@section('widgets')
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('student.concerns.create') }}" class="mb-6 px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">+ Report a Concern</a>

            @if ($concerns->count())
                <table class="min-w-full divide-y divide-gray-200 bg-white shadow overflow-hidden sm:rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">CDC Response</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($concerns as $concern)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $concern->title }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium {{ $concern->is_private ? 'bg-yellow-100 text-yellow-600' : 'bg-[#e6f0e6] text-[#004d26]' }} rounded">
                                        {{ $concern->is_private ? 'Private Note' : 'Concern' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium @switch($concern->status)
                                        @case('received') bg-[#fef3c7] text-[#92400e] @break
                                        @case('being_handled') bg-[#dbeafe] text-[#1e40af] @break
                                        @case('resolved') bg-[#d1fae5] text-[#065f46] @break
                                        @default bg-gray-100 text-gray-700 @endswitch rounded">
                                        {{ ucfirst($concern->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $concern->created_at->format('M d, Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($concern->response)
                                        <div class="text-sm text-gray-900">{{ \Illuminate\Support\Str::limit($concern->response, 60) }}</div>
                                    @else
                                        <span class="text-sm text-gray-400">No response yet</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $concerns->links() }}
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No concerns or notes yet.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
