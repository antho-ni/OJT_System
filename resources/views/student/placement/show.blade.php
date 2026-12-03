<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Placement</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">Company</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $placement->site->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Contact Person</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->site->contact_person ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Contact Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->site->contact_email ?? '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-[#004d26]">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->site->address ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Schedule</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->schedule ?? $placement->site->schedule ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Required Hours</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->required_hours }} hours</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="px-2 py-1 text-xs font-medium bg-[#cfe6cf] text-[#006633] rounded">
                                    {{ ucfirst($placement->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-[#004d26]">Batch</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $placement->batch->term }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-6 flex gap-4">
                <a href="{{ route('student.daily_logs.index') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Log Daily Hours</a>
                <a href="{{ route('student.requirements.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">View Requirements</a>
            </div>
        </div>
    </div>
</x-app-layout>
