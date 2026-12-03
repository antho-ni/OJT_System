<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">OJT Reports</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <form method="GET" action="{{ route('cdc.reports.index') }}" class="flex items-center gap-4">
                        <x-input-label for="batch_id" :value="__('Filter by Batch')" class="sr-only" />
                        <select id="batch_id" class="block mt-1 w-auto" name="batch_id">
                            <option value="">All Batches</option>
                            @foreach ($batches as $batch)
                                <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->term }}</option>
                            @endforeach
                        </select>

                        <div class="flex gap-2 ml-auto">
                            <a href="{{ route('cdc.reports.export_csv', ['batch_id' => request('batch_id')]) }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">
                                Export CSV
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Completion Stats -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:grid-cols-4 mb-8">
                @foreach ($completionStats as $stat)
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
                        <div class="text-sm font-medium text-[#004d26]">{{ $stat['batch']->term }}</div>
                        <div class="text-2xl font-semibold text-gray-900 mt-1">{{ $stat['completed'] }} / {{ $stat['total'] }}</div>
                        <div class="text-sm text-gray-500 mt-1">{{ $stat['completion_rate'] }}% completed</div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="bg-[#006633] h-2 rounded-full" style="width: {{ $stat['completion_rate'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Placements Table -->
            @if ($placements->count())
                <table class="min-w-full divide-y divide-gray-200 bg-white shadow overflow-hidden sm:rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Site</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Batch</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Required Hours</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($placements as $placement)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $placement->student->first_name }} {{ $placement->student->last_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $placement->student->course }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $placement->site->company_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $placement->batch->term }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $placement->required_hours }} hrs</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium @switch($placement->status)
                                        @case('ongoing') bg-[#dbeafe] text-[#1e40af] @break
                                        @case('completed') bg-[#d1fae5] text-[#065f46] @break
                                        @default bg-gray-100 text-gray-700 @endswitch rounded">
                                        {{ ucfirst($placement->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No placements found.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
