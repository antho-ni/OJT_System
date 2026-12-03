<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $site->company_name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('cdc.sites.index') }}" class="text-gray-600 hover:text-gray-900">← Back to sites</a>
                @if (!$site->is_archived)
                    <a href="{{ route('cdc.sites.edit', $site) }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Edit Site</a>
                @endif
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Company Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Contact Person</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->contact_person ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Contact Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->contact_email ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Contact Phone</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->contact_phone ?? '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->address ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Schedule</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->schedule ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Allowance</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @if ($site->allowance)
                                    PHP {{ number_format($site->allowance_amount ?? 0) }}
                                @else
                                    None
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">MOA Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($site->moa_status) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">MOA Validity</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->moa_validity_date ? $site->moa_validity_date->format('M d, Y') : '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Accepted Courses</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @foreach ($site->courses as $course)
                                    <span class="inline-block px-2 py-1 text-xs bg-[#cfe6cf] text-[#004d26] rounded mr-1 mb-1">{{ $course->code }}</span>
                                @endforeach
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Notes from Past Batches</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $site->notes_from_past_batches ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="px-2 py-1 text-xs font-medium {{ $site->is_archived ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }} rounded">
                                    {{ $site->is_archived ? 'Archived' : 'Active' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Slots</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @foreach ($site->slots as $slot)
                                    <div>{{ $slot->batch->term ?? 'Batch' }}: {{ $slot->filled_slots }}/{{ $slot->total_slots }} ({{ $slot->status }})</div>
                                @endforeach
                                @if ($site->slots->isEmpty())
                                    <span class="text-gray-500">No slots configured</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

