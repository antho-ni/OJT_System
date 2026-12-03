<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Student Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($placement)
                <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900">My Placement</h3>
                        <p class="mt-1 text-sm text-gray-600">Your current OJT assignment.</p>
                    </div>
                    <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Company</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $placement->site->company_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Required Hours</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $placement->required_hours }} hrs</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded">
                                        {{ ucfirst($placement->status) }}
                                    </span>
                                </dd>
                            </div>
                        </div>
                        <div class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Hours Progress</dt>
                            <div class="w-full bg-gray-200 rounded-full h-4 mt-1">
                                <div class="bg-[#006633] h-4 rounded-full" style="width: {{ min(($totalHours / max($placement->required_hours, 1)) * 100, 100) }}%"></div>
                            </div>
                            <div class="text-sm text-gray-500 mt-1">{{ $totalHours }} / {{ $placement->required_hours }} hours logged</div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-medium text-yellow-800">No Placement Yet</h3>
                    <p class="mt-1 text-sm text-yellow-700">You haven't been placed at an OJT site yet. Browse available sites and apply.</p>
                    <a href="{{ route('student.sites.index') }}" class="mt-4 inline-block px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Browse Sites</a>
                </div>
            @endif

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                    <p class="mt-1 text-sm text-gray-600">Your latest daily logs.</p>
                </div>
                <div class="px-4 py-5 border-t border-gray-200 sm:px-6">
                    @if ($lastLog)
                        <div class="text-sm">
                            <div class="text-gray-900">{{ $lastLog->log_date->format('M d, Y') }}</div>
                            <div class="text-gray-500">{{ $lastLog->hours }} hours logged</div>
                            @if ($lastLog->category_tags)
                                <div class="text-gray-500 mt-1">{{ $lastLog->category_tags }}</div>
                            @endif
                        </div>
                    @else
                        <div class="text-sm text-gray-500">No daily logs yet. Start logging your hours.</div>
                    @endif
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('student.daily_logs.index') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">View All Daily Logs</a>
                <a href="{{ route('student.sites.index') }}" class="ml-3 px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Browse Sites</a>
            </div>
        </div>
    </div>
</x-app-layout>

