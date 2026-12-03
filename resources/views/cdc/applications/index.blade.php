<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Applications & Placement</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <form method="GET" action="{{ route('cdc.applications.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div>
                            <x-input-label for="batch_id" :value="__('Batch')" />
                            <select id="batch_id" class="block mt-1 w-full" name="batch_id">
                                <option value="">All Batches</option>
                                @foreach ($batches as $batch)
                                    <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->term }}</option>
                                @endforeach
                            </select>
                        </div>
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

            <!-- Applications Table -->
            @if ($applications->count())
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">Student Applications</h3>
                    </div>
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Course</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Site</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Batch</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Applied</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($applications as $app)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $app->student->first_name }} {{ $app->student->last_name }}</div>
                                            <div class="text-sm text-gray-500">{{ $app->student->student_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $app->student->course }}</div>
                                        </td>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if ($app->status === 'applied')
                                                <form method="POST" action="{{ route('cdc.applications.update', $app) }}" class="inline-block mr-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="px-3 py-1 bg-[#006633] text-white text-xs rounded hover:bg-[#004d26]" onclick="return confirm('Approve this application?')">
                                                        Approve
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('cdc.applications.update', $app) }}" class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-3 py-1 bg-[#dc2626] text-white text-xs rounded hover:bg-[#b91c1c]" onclick="return confirm('Reject this application?')">
                                                        Reject
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs">{{ ucfirst($app->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $applications->links() }}
                    </div>
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No applications found.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
