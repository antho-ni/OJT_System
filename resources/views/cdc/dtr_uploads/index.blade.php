<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">DTR Verification</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <form method="GET" action="{{ route('cdc.dtr_uploads.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div>
                            <x-input-label for="student_id" :value="__('Student')" />
                            <select id="student_id" class="block mt-1 w-full" name="student_id">
                                <option value="">All Students</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>{{ $student->first_name }} {{ $student->last_name }}</option>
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

            <!-- DTR Uploads Table -->
            @if ($uploads->count())
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">DTR Uploads</h3>
                        <p class="mt-1 text-sm text-gray-600">Students upload signed DTR photos for CDC verification.</p>
                    </div>
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Week</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Photo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Uploaded</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($uploads as $upload)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $upload->student->first_name }} {{ $upload->student->last_name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $upload->week_start->format('M d') }} - {{ $upload->week_end->format('M d') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ Storage::url($upload->photo_url) }}" class="text-[#006633] hover:text-[#004d26] text-sm underline">View Photo</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-medium @switch($upload->status)
                                                @case('pending') bg-[#fef3c7] text-[#92400e] @break
                                                @case('verified') bg-[#d1fae5] text-[#065f46] @break
                                                @case('rejected') bg-[#fee2e2] text-[#dc2626] @break
                                                @default bg-gray-100 text-gray-700 @endswitch rounded">
                                                {{ ucfirst($upload->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $upload->created_at->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if ($upload->status === 'pending')
                                                <form method="POST" action="{{ route('cdc.dtr_uploads.verify', $upload) }}" class="inline-block mr-2">
                                                    @csrf
                                                    <input type="hidden" name="status" value="verified">
                                                    <button type="submit" class="px-3 py-1 bg-[#006633] text-white text-xs rounded hover:bg-[#004d26]" onclick="return confirm('Verify this DTR?')">
                                                        Verify
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('cdc.dtr_uploads.verify', $upload) }}" class="inline-block">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-3 py-1 bg-[#dc2626] text-white text-xs rounded hover:bg-[#b91c1c]" onclick="return confirm('Reject this DTR?')">
                                                        Reject
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs">{{ ucfirst($upload->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $uploads->links() }}
                    </div>
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No DTR uploads found.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
