<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supplier Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-md">{{ session('info') }}</div>
            @endif

            <!-- Profile Incomplete Warning -->
            @if(!$supplier)
                <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-yellow-500 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 3a9 9 0 100 18A9 9 0 0012 3z" />
                        </svg>
                        <div>
                            <h3 class="font-medium text-yellow-800">Company Profile Required</h3>
                            <p class="text-sm text-yellow-700 mt-1">You must complete your company profile before applying for tenders.</p>
                            <a href="{{ route('supplier.profile') }}" class="mt-2 inline-block bg-yellow-500 text-white text-sm px-4 py-2 rounded hover:bg-yellow-600">
                                Complete Profile
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Welcome + Status -->
                <div class="bg-white rounded-lg shadow-sm p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $supplier->company_name }}</h3>
                        <p class="text-sm text-gray-500">NIF: {{ $supplier->nif_number }} &bull; {{ $supplier->address_district }}, Timor-Leste</p>
                    </div>
                    <div class="mt-3 sm:mt-0">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $supplier->status === 'active' ? 'bg-green-100 text-green-800' :
                               ($supplier->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                               'bg-red-100 text-red-800') }}">
                            {{ ucfirst($supplier->status) }}
                        </span>
                    </div>
                </div>
            @endif

            <!-- My Applications -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">My Recent Applications</h3>
                    <a href="{{ route('applications.index') }}" class="text-sm text-blue-600 hover:underline">View all</a>
                </div>
                @if($applications->isEmpty())
                    <div class="p-6 text-center text-gray-400">
                        <p>No applications yet. Browse open tenders below to get started.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($applications as $app)
                            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 text-sm">{{ $app->tender->title ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $app->application_number }} &bull; {{ $app->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="mt-2 sm:mt-0 flex items-center space-x-3">
                                    @php
                                        $statusColors = [
                                            'draft' => 'bg-gray-100 text-gray-700',
                                            'submitted' => 'bg-blue-100 text-blue-700',
                                            'under_review' => 'bg-yellow-100 text-yellow-700',
                                            'compliant' => 'bg-green-100 text-green-700',
                                            'non_compliant' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="text-xs px-2 py-1 rounded-full {{ $statusColors[$app->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                    </span>
                                    <a href="{{ route('applications.show', $app) }}" class="text-sm text-blue-600 hover:underline">View</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Open Tenders -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">Open Tenders</h3>
                    <a href="{{ route('tenders.index') }}" class="text-sm text-blue-600 hover:underline">View all</a>
                </div>
                @if($openTenders->isEmpty())
                    <div class="p-6 text-center text-gray-400">No open tenders at this time.</div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($openTenders as $tender)
                            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 text-sm">{{ $tender->title }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $tender->reference_number }} &bull;
                                        Deadline: {{ $tender->prequalification_deadline->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="mt-2 sm:mt-0 flex items-center space-x-3">
                                    <span class="text-xs px-2 py-1 rounded-full bg-blue-50 text-blue-700 capitalize">{{ $tender->category }}</span>
                                    <a href="{{ route('tenders.show', $tender) }}" class="text-sm text-blue-600 hover:underline">Details</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
