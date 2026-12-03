<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Announcements</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('cdc.announcements.create') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">+ Post Announcement</a>
            </div>

            @if ($announcements->count())
                <table class="min-w-full divide-y divide-gray-200 bg-white shadow overflow-hidden sm:rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Audience</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Posted By</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Expires</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($announcements as $announcement)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $announcement->title }}</div>
                                    <div class="text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($announcement->content, 80) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium {{ $announcement->target_audience === 'all' ? 'bg-[#e6f0e6] text-[#004d26]' : 'bg-[#cfe6cf] text-[#006633]' }} rounded">
                                        {{ ucfirst($announcement->target_audience) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $announcement->course?->code ?? 'All' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $announcement->createdBy->first_name }} {{ $announcement->createdBy->last_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $announcement->expires_at ? $announcement->expires_at->format('M d, Y') : 'Never' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('cdc.announcements.edit', $announcement) }}" class="text-[#006633] hover:text-[#004d26]">Edit</a>
                                    <form method="POST" action="{{ route('cdc.announcements.destroy', $announcement) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:text-red-900 text-sm" onclick="return confirm('Delete this announcement?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $announcements->links() }}
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No announcements posted yet.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
