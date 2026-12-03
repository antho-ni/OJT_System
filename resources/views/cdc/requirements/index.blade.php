<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Requirements Tracking</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Batch Selector -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6">
                    <form method="GET" action="{{ route('cdc.requirements.index') }}" class="flex items-center gap-4">
                        <x-input-label for="batch_id" :value="__('Select Batch')" class="sr-only" />
                        <select id="batch_id" class="block mt-1 w-auto" name="batch_id" onchange="this.form.submit()">
                            <option value="">-- Select Batch --</option>
                            @foreach ($batches as $batch)
                                <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->term }}</option>
                            @endforeach
                        </select>
                        @if ($batch)
                            <a href="{{ route('cdc.requirements.index') }}" class="px-4 py-2 bg-gray-200 text-[#004d26] rounded hover:bg-gray-300">Clear</a>
                        @endif
                    </form>
                </div>
            </div>

            @if ($batch)
                <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                    <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Checklist for {{ $batch->term }}</h3>
                            <p class="mt-1 text-sm text-gray-600">Define requirement items for this term.</p>
                        </div>
                        <button class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]" onclick="document.getElementById('add-requirement-form').classList.remove('hidden')">
                            + Add Requirement
                        </button>
                    </div>

                    <!-- Add Requirement Form -->
                    <div id="add-requirement-form" class="hidden px-4 py-5 border-t border-gray-200 sm:px-6">
                        <form method="POST" action="{{ route('cdc.requirements.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                            @csrf
                            <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                            <div>
                                <x-input-label for="name" :value="__('Requirement Name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                            <div class="sm:col-span-2">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" class="block mt-1 w-full" name="description" rows="2"></textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                            <div>
                                <div class="flex items-center">
                                    <input id="is_required" name="is_required" type="checkbox" class="h-4 w-4 text-[#006633] rounded focus:ring-[#006633]" checked>
                                    <x-input-label for="is_required" :value="__('Required')" class="ml-2" />
                                </div>
                            </div>
                            <div class="flex items-end">
                                <x-primary-button>Add</x-primary-button>
                            </div>
                        </form>
                    </div>

                    <!-- Requirements List -->
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        @if ($requirements->count())
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Requirement</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Order</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($requirements as $req)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $req->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $req->description ?? '—' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs font-medium {{ $req->is_required ? 'bg-[#e6f0e6] text-[#004d26]' : 'bg-gray-100 text-gray-700' }} rounded">
                                                    {{ $req->is_required ? 'Required' : 'Optional' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $req->sort_order }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <form method="POST" action="{{ route('cdc.requirements.destroy', $req) }}" class="inline-block mr-2">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs" onclick="return confirm('Delete this requirement?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-sm text-gray-500">No requirements defined for this batch yet.</p>
                        @endif
                    </div>
                </div>

                <!-- Student Requirements Matrix -->
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">Student Requirement Status</h3>
                        <p class="mt-1 text-sm text-gray-600">Mark each student's requirement items as submitted/approved.</p>
                    </div>
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Course</th>
                                    @foreach ($requirements as $req)
                                        <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">{{ $req->name }}</th>
                                    @endforeach
                                    <th class="px-6 py-3 text-left text-xs font-medium text-[#004d26] uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($students as $student)
                                    @php
                                        $statuses = [];
                                        foreach ($requirements as $req) {
                                            $sr = \App\Models\StudentRequirement::where('student_id', $student->id)
                                                ->where('requirement_id', $req->id)
                                                ->first();
                                            $statuses[$req->id] = $sr?->status ?? 'missing';
                                        }
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</div>
                                            <div class="text-sm text-gray-500">{{ $student->student_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $student->course }}</div>
                                        </td>
                                        @foreach ($requirements as $req)
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <form method="POST" action="{{ route('cdc.requirements.update-student', $req->id, $student->id) }}">
                                                    @csrf
                                                    <select name="status" class="block text-xs p-1 border rounded" onchange="this.form.submit()">
                                                        <option value="missing" {{ $statuses[$req->id] === 'missing' ? 'selected' : '' }}>Missing</option>
                                                        <option value="submitted" {{ $statuses[$req->id] === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                                        <option value="approved" {{ $statuses[$req->id] === 'approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="rejected" {{ $statuses[$req->id] === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                    </select>
                                                </form>
                                            </td>
                                        @endforeach
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="text-gray-400">Review individually</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
