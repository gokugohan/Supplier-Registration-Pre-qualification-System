<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Procurement Dashboard
            </h2>
            <a href="{{ route('tenders.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                + New Tender
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- KPI Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow-sm p-4 text-center">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Tenders</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_tenders'] }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ $stats['published_tenders'] }} published</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-4 text-center">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Applications</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_applications'] }}</p>
                    <p class="text-xs text-yellow-600 mt-1">{{ $stats['pending_review'] }} pending review</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-4 text-center">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Under Review</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['under_review'] }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-4 text-center">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Suppliers</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_suppliers'] }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ $stats['active_suppliers'] }} active</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Applications -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-semibold text-gray-900">Applications Needing Attention</h3>
                        <a href="{{ route('applications.index') }}" class="text-sm text-blue-600 hover:underline">View all</a>
                    </div>
                    @if($recentApplications->isEmpty())
                        <div class="p-6 text-center text-gray-400">No pending applications.</div>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach($recentApplications as $app)
                                <div class="px-6 py-3 flex items-center justify-between hover:bg-gray-50">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-900 text-sm truncate">{{ $app->supplier->company_name ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ $app->application_number }} &bull; {{ $app->tender->title ?? '' }}</p>
                                    </div>
                                    <div class="ml-3 flex-shrink-0">
                                        @php
                                            $c = $app->status === 'submitted' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700';
                                        @endphp
                                        <span class="text-xs px-2 py-0.5 rounded-full {{ $c }}">
                                            {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Recent Tenders -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-semibold text-gray-900">Recent Tenders</h3>
                        <a href="{{ route('tenders.admin') }}" class="text-sm text-blue-600 hover:underline">Manage all</a>
                    </div>
                    @if($recentTenders->isEmpty())
                        <div class="p-6 text-center text-gray-400">No tenders created yet.</div>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach($recentTenders as $tender)
                                <div class="px-6 py-3 flex items-center justify-between hover:bg-gray-50">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-900 text-sm truncate">{{ $tender->title }}</p>
                                        <p class="text-xs text-gray-500">{{ $tender->reference_number }}</p>
                                    </div>
                                    <div class="ml-3 flex-shrink-0">
                                        @php
                                            $tc = match($tender->status) {
                                                'published' => 'bg-green-100 text-green-700',
                                                'draft' => 'bg-gray-100 text-gray-600',
                                                'closed' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-600'
                                            };
                                        @endphp
                                        <span class="text-xs px-2 py-0.5 rounded-full {{ $tc }}">{{ ucfirst($tender->status) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
