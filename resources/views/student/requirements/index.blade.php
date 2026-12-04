@extends('layouts.student', ['title' => 'My Requirements', 'activePage' => 'requirements'])

@section('widgets')
    <x-student.widgets.requirements-progress :submittedCount="0" :totalRequirements="6" />
    <x-student.widgets.application-status :application="$latestApplication ?? null" />
    <x-student.widgets.upcoming-deadlines :announcements="$announcements ?? collect()" />
    <x-student.widgets.contact-cdc />
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (!$batch)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-yellow-800">No Active Batch</h3>
                    <p class="mt-1 text-sm text-yellow-700">You don't have an active application or placement yet. Apply to an OJT site first.</p>
                    <a href="{{ route('student.sites.index') }}" class="mt-4 inline-block px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Browse Sites</a>
                </div>
            @elseif ($requirements->isEmpty())
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-500">No requirements defined for {{ $batch->term }} yet.</p>
                </div>
            @else
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">Checklist for {{ $batch->term }}</h3>
                        <p class="mt-1 text-sm text-gray-600">Upload evidence for each requirement item.</p>
                    </div>

                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        @foreach ($requirements as $req)
                            <div class="flex items-start justify-between mb-6 pb-6 border-b border-gray-100 last:border-0">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $req->name }}</h4>
                                        @if ($req->is_required)
                                            <span class="px-2 py-0.5 text-xs font-medium bg-[#e6f0e6] text-[#004d26] rounded">Required</span>
                                        @else
                                            <span class="px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-700 rounded">Optional</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">{{ $req->description ?? '—' }}</p>
                                    <div class="mt-2">
                                        <span class="text-xs font-medium @switch($req->student_status)
                                            @case('missing') text-[#dc2626] @break
                                            @case('submitted') text-[#92400e] @break
                                            @case('approved') text-[#065f46] @break
                                            @case('rejected') text-[#dc2626] @break
                                            @default text-gray-500 @endswitch">
                                            {{ ucfirst($req->student_status) }}
                                        </span>
                                        @if ($req->notes)
                                            <p class="mt-1 text-xs text-gray-500">{{ $req->notes }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if ($req->student_status === 'missing' || $req->student_status === 'rejected')
                                    <form method="POST" action="{{ route('student.requirements.store', $req->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="flex flex-col sm:flex-row gap-3 mt-3 sm:mt-0">
                                            <input type="file" name="file" class="block text-sm text-[#004d26] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#e6f0e6] file:text-[#006633] hover:file:bg-[#cfe6cf]" accept=".pdf,.jpg,.jpeg,.png" required />
                                            <textarea name="notes" class="block mt-1 sm:mt-0 w-full sm:w-48" rows="2" placeholder="Notes (optional)"></textarea>
                                            <button type="submit" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Submit</button>
                                        </div>
                                    </form>
                                @elseif ($req->student_status === 'submitted')
                                    <div class="mt-3 sm:mt-0 flex flex-col sm:flex-row gap-3 items-end">
                                        <a href="{{ Storage::url($req->submitted_file) }}" class="text-[#006633] hover:text-[#004d26] text-sm underline">View uploaded file</a>
                                        <span class="px-2 py-0.5 text-xs font-medium bg-[#fef3c7] text-[#92400e] rounded">Pending review</span>
                                    </div>
                                @elseif ($req->student_status === 'approved')
                                    <div class="mt-3 sm:mt-0 flex flex-col sm:flex-row gap-3 items-end">
                                        <a href="{{ Storage::url($req->submitted_file) }}" class="text-[#006633] hover:text-[#004d26] text-sm underline">View uploaded file</a>
                                        <span class="px-2 py-0.5 text-xs font-medium bg-[#d1fae5] text-[#065f46] rounded">Approved</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
