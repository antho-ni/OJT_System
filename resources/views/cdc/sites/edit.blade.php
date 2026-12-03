<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit {{ $site->company_name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('cdc.sites.update', $site) }}" class="bg-white shadow overflow-hidden sm:rounded-lg">
                @csrf
                @method('PUT')

                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Update Site Information</h3>
                    <p class="mt-1 text-sm text-gray-600">Edit details about this OJT partner company.</p>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="company_name" :value="__('Company Name')" />
                            <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" :value="old('company_name', $site->company_name)" required />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="contact_person" :value="__('Contact Person')" />
                            <x-text-input id="contact_person" class="block mt-1 w-full" type="text" name="contact_person" :value="old('contact_person', $site->contact_person)" />
                            <x-input-error :messages="$errors->get('contact_person')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="contact_email" :value="__('Contact Email')" />
                            <x-text-input id="contact_email" class="block mt-1 w-full" type="email" name="contact_email" :value="old('contact_email', $site->contact_email)" />
                            <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="contact_phone" :value="__('Contact Phone')" />
                            <x-text-input id="contact_phone" class="block mt-1 w-full" type="text" name="contact_phone" :value="old('contact_phone', $site->contact_phone)" />
                            <x-input-error :messages="$errors->get('contact_phone')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="address" :value="__('Address')" />
                            <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address', $site->address)" />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="schedule" :value="__('Schedule')" />
                            <x-text-input id="schedule" class="block mt-1 w-full" type="text" name="schedule" :value="old('schedule', $site->schedule)" placeholder="e.g. Mon-Fri 8:00AM-5:00PM" />
                            <x-input-error :messages="$errors->get('schedule')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-input-label for="course_ids" :value="__('Accepted Courses')" />
                        <select id="course_ids" class="block mt-1 w-full" name="course_ids[]" multiple>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ in_array($course->id, $selected) ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Hold Ctrl/Cmd to select multiple courses.</p>
                        <x-input-error :messages="$errors->get('course_ids.*')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 mt-6">
                        <div>
                            <div class="flex items-center">
                                <input id="allowance" name="allowance" type="checkbox" class="h-4 w-4 text-[#006633] rounded focus:ring-[#006633]" {{ $site->allowance || old('allowance') ? 'checked' : '' }}>
                                <x-input-label for="allowance" :value="__('Offers Allowance')" class="ml-2" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="allowance_amount" :value="__('Allowance Amount (PHP)')" />
                            <x-text-input id="allowance_amount" class="block mt-1 w-full" type="number" name="allowance_amount" :value="old('allowance_amount', $site->allowance_amount)" step="0.01" min="0" />
                            <x-input-error :messages="$errors->get('allowance_amount')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-input-label for="moa_status" :value="__('MOA Status')" />
                        <select id="moa_status" class="block mt-1 w-full" name="moa_status" required>
                            <option value="none" {{ (old('moa_status', $site->moa_status) === 'none') ? 'selected' : '' }}>None</option>
                            <option value="draft" {{ (old('moa_status') === 'draft') ? 'selected' : '' }}>Draft</option>
                            <option value="signed" {{ (old('moa_status') === 'signed') ? 'selected' : '' }}>Signed</option>
                            <option value="expired" {{ (old('moa_status') === 'expired') ? 'selected' : '' }}>Expired</option>
                        </select>
                        <x-input-error :messages="$errors->get('moa_status')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="moa_validity_date" :value="__('MOA Validity Date')" />
                        <x-text-input id="moa_validity_date" class="block mt-1 w-full" type="date" name="moa_validity_date" :value="old('moa_validity_date', $site->moa_validity_date?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('moa_validity_date')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <x-input-label for="notes_from_past_batches" :value="__('Notes from Past Batches')" />
                        <textarea id="notes_from_past_batches" class="block mt-1 w-full" name="notes_from_past_batches" rows="4">{{ old('notes_from_past_batches', $site->notes_from_past_batches) }}</textarea>
                        <x-input-error :messages="$errors->get('notes_from_past_batches')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center">
                            <input id="is_archived" name="is_archived" type="checkbox" class="h-4 w-4 text-[#006633] rounded focus:ring-[#006633]" {{ $site->is_archived || old('is_archived') ? 'checked' : '' }}>
                            <x-input-label for="is_archived" :value="__('Archive this site')" class="ml-2" />
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Archived sites are hidden from student browsing.</p>
                    </div>
                </div>

                <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                    <a href="{{ route('cdc.sites.show', $site) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Cancel</a>
                    <x-primary-button class="ms-3">
                        Update Site
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


