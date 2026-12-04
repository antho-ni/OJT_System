@extends('layouts.student', ['title' => 'Site Details', 'activePage' => 'sites'])

@section('widgets')
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('student.sites.index') }}" class="text-gray-600 hover:text-gray-900">← Back to sites</a>
                <form method="POST" action="{{ route('student.applications.store') }}" class="inline">
                    @csrf
                    <input type="hidden" name="site_id" value="{{ $site->id }}">
                    <input type="hidden" name="batch_id" value="{{ $site->slots->first()?->batch_id ?? '' }}">
                    <button type="submit" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Apply to Site</button>
                </form>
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
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
