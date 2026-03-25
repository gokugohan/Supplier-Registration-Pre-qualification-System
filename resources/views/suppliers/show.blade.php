<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Supplier: {{ $supplier->company_name }}
            </h2>
            <a href="{{ route('reports.supplier', $supplier) }}" class="px-4 py-2 bg-purple-600 text-white text-sm rounded-md hover:bg-purple-700">
                View History Report
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Company Details -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $supplier->company_name }}</h3>
                        @if($supplier->trading_name)
                            <p class="text-sm text-gray-500">t/a {{ $supplier->trading_name }}</p>
                        @endif
                    </div>
                    @php
                        $statusClass = match($supplier->status) {
                            'active' => 'bg-green-100 text-green-800',
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'suspended' => 'bg-orange-100 text-orange-800',
                            'blacklisted' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-700'
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusClass }}">{{ ucfirst($supplier->status) }}</span>
                </div>

                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-gray-400">NIF Number</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->nif_number }}</dd>
                    </div>
                    @if($supplier->sorca_number)
                        <div>
                            <dt class="text-xs text-gray-400">SORCA Number</dt>
                            <dd class="font-medium text-gray-800">{{ $supplier->sorca_number }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs text-gray-400">Business Type</dt>
                        <dd class="font-medium text-gray-800 capitalize">{{ str_replace('_', ' ', $supplier->business_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">District</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->address_district }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Phone</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Email</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->email ?? $supplier->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Established</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->established_year }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Employees</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->number_of_employees }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Registered</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->registered_at?->format('d M Y') ?? 'N/A' }}</dd>
                    </div>
                </dl>

                @if(auth()->user()->isAdmin())
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <form method="POST" action="{{ route('suppliers.status', $supplier) }}" class="flex items-center space-x-3">
                            @csrf
                            @method('PUT')
                            <select name="status" class="text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                @foreach(['active', 'pending', 'suspended', 'blacklisted'] as $s)
                                    <option value="{{ $s }}" {{ $supplier->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-4 py-2 bg-gray-600 text-white text-sm rounded-md hover:bg-gray-700">Update Status</button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Applications History -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Applications ({{ $supplier->applications->count() }})</h3>
                </div>
                @if($supplier->applications->isEmpty())
                    <div class="p-6 text-center text-gray-400">No applications submitted.</div>
                @else
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Application #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tender</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Decision</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($supplier->applications as $app)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 text-sm font-medium text-gray-800">{{ $app->application_number }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">
                                        <p>{{ Str::limit($app->tender->title ?? 'N/A', 40) }}</p>
                                        <p class="text-xs text-gray-400">{{ $app->tender->reference_number ?? '' }}</p>
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">
                                            {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3">
                                        @if($app->final_decision)
                                            <span class="text-xs font-medium {{ $app->final_decision === 'qualified' ? 'text-green-700' : 'text-red-700' }}">
                                                {{ ucfirst($app->final_decision) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm">{{ $app->total_score !== null ? $app->total_score : '-' }}</td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('applications.show', $app) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
