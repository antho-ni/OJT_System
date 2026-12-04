<!-- Widget: Getting Started Checklist (NO placement only) -->
<!-- Accepts: $completedSteps (array of completed step keys) -->
<div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-[#f0f5f0]">
        <h3 class="text-sm font-semibold text-[#006633]">Getting Started</h3>
        <p class="text-xs text-gray-500 mt-1">Steps to begin your OJT</p>
    </div>
    <div class="px-4 py-3 space-y-3">
        @php
            // Checklist items: key => [label, route, done]
            $steps = [
                'profile'     => ['Complete your profile', route('profile.edit'), isset($completedSteps) && in_array('profile', $completedSteps)],
                'requirements'=> ['Review requirements', route('student.requirements.index'), isset($completedSteps) && in_array('requirements', $completedSteps)],
                'browse'      => ['Browse OJT sites', route('student.sites.index'), isset($completedSteps) && in_array('browse', $completedSteps)],
                'apply'       => ['Submit an application', route('student.applications.index'), isset($completedSteps) && in_array('apply', $completedSteps)],
            ];
            $doneCount = collect($steps)->where('done', true)->count();
            $totalCount = count($steps);
        @endphp

        @foreach ($steps as $key => $step)
            <div class="flex items-center gap-3">
                <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold
                       {{ $step[2] ? 'bg-[#006633] text-white' : 'bg-gray-200 text-gray-500' }} border-2">
                    {{ $step[2] ? '&#10003;' : $loop->index }}
                </span>
                <a href="{{ $step[1] }}"
                   class="text-sm {{ $step[2] ? 'text-gray-500 line-through' : 'text-[#006633] hover:text-[#004d26] font-medium' }}
                          {{ isset($completedSteps) && in_array($key, $completedSteps) ? 'cursor-not-allowed' : '' }}">
                    {{ $step[0] }}
                </a>
            </div>
        @endforeach

        <div class="mt-3 pt-3 border-t border-gray-200">
            <div class="flex justify-between text-xs mb-1">
                <span class="text-gray-600">{{ $doneCount }} / {{ $totalCount }} completed</span>
                <span class="text-sm font-semibold text-[#006633]">{{ round(($doneCount / $totalCount) * 100) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-[#006633] h-2 rounded-full" style="width: {{ round(($doneCount / $totalCount) * 100) }}%"></div>
            </div>
        </div>
    </div>
</div>
