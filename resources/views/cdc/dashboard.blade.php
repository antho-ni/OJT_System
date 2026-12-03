<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">CDC Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- KPI Cards -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="text-sm font-medium text-gray-500">Total Sites</div>
                        <div class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalSites }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="text-sm font-medium text-gray-500">Active Sites</div>
                        <div class="text-2xl font-semibold text-gray-900 mt-1">{{ $activeSites }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="text-sm font-medium text-gray-500">Total Students</div>
                        <div class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalStudents }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="text-sm font-medium text-gray-500">Placed (Ongoing)</div>
                        <div class="text-2xl font-semibold text-gray-900 mt-1">{{ $placedStudents }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="text-sm font-medium text-gray-500">Completed</div>
                        <div class="text-2xl font-semibold text-gray-900 mt-1">{{ $completedStudents }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                <div class="space-x-2">
                    <a href="{{ route('cdc.sites.index') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Manage Sites</a>
                    <a href="{{ route('cdc.sites.create') }}" class="px-4 py-2 bg-[#006633] text-white rounded hover:bg-[#004d26]">Add Site</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

