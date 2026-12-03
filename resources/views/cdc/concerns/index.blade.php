<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Concerns & Grievances</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <form method="GET" action="{{ route('cdc.concerns.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" class="block mt-1 w-full" name="status">
                                <option value="">All Statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Concerns Table -->
            @if ($concerns->count())
                <table class="min-w-full divide-y divide-gray-200 bg-white shadow overflow-hidden sm:rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Received</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($concerns as $concern)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $concern->student->first_name }} {{ $concern->student->last_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $concern->student->student_number }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $concern->title }}</div>
                                    @if ($concern->is_private)
                                        <span class="text-xs text-yellow-600 bg-yellow-100 px-2 py-1 rounded">Private</span>
                                    @endif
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
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('cdc.concerns.show', $concern) }}" class="text-[#006633] hover:text-[#004d26]">View</a>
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
                    <p class="text-gray-500">No concerns reported.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
