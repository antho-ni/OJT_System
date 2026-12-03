<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">OJT Site Directory</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('cdc.sites.create') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">
                    + Add Partner Site
                </a>
                <a href="{{ route('cdc.sites.index', ['include_archived' => true]) }}" class="text-sm text-gray-500 hover:text-gray-700">
                    {{ request('include_archived') ? 'Show Active Only' : 'Show Archived' }}
                </a>
            </div>

            @if ($sites->count())
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Courses</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slots</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Allowance</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">MOA</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($sites as $site)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $site->company_name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $site->contact_person ?? '—' }}</div>
                                        <div class="text-sm text-gray-500">{{ $site->contact_email ?? '—' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @foreach ($site->courses as $course)
                                                <span class="inline-block px-2 py-1 text-xs bg-[#cfe6cf] text-[#004d26] rounded mr-1">{{ $course->code }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @foreach ($site->slots as $slot)
                                                {{ $slot->filled_slots }}/{{ $slot->total_slots }} ({{ $slot->term ?? 'batch' }})
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @if ($site->allowance)
                                                ${{ number_format($site->allowance_amount ?? 0) }}
                                            @else
                                                <span class="text-gray-400">None</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-medium {{ $site->moa_status === 'signed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }} rounded">
                                            {{ ucfirst($site->moa_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="{{ route('cdc.sites.show', $site) }}" class="text-[#006633] hover:text-[#004d26]">View</a>
                                        @if (!$site->is_archived)
                                            <a href="{{ route('cdc.sites.edit', $site) }}" class="ml-3 text-gray-600 hover:text-gray-900">Edit</a>
                                            <form method="POST" action="{{ route('cdc.sites.destroy', $site) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ml-3 text-red-600 hover:text-red-900" onclick="return confirm('Archive this site?')">
                                                    Archive
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400">Archived</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $sites->links() }}
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg">
                    <p class="text-gray-500">No partner sites found.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>


