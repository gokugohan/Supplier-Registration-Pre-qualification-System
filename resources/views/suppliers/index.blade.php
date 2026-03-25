<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supplier Registry
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIF</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">District</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($suppliers as $supplier)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $supplier->company_name }}</p>
                                    @if($supplier->trading_name)
                                        <p class="text-xs text-gray-400">t/a {{ $supplier->trading_name }}</p>
                                    @endif
                                    <p class="text-xs text-gray-400">{{ $supplier->user->email ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $supplier->nif_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $supplier->address_district }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700 capitalize">{{ str_replace('_', ' ', $supplier->business_type) }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass = match($supplier->status) {
                                            'active' => 'bg-green-100 text-green-700',
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'suspended' => 'bg-orange-100 text-orange-700',
                                            'blacklisted' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-600'
                                        };
                                    @endphp
                                    <span class="text-xs px-2 py-0.5 rounded-full {{ $statusClass }}">{{ ucfirst($supplier->status) }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $supplier->registered_at?->format('d M Y') ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('reports.supplier', $supplier) }}" class="text-xs text-purple-600 hover:underline">History</a>
                                        @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('suppliers.status', $supplier) }}" class="flex items-center space-x-1">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="text-xs border-gray-200 rounded focus:ring-indigo-500">
                                                    @foreach(['active', 'pending', 'suspended', 'blacklisted'] as $s)
                                                        <option value="{{ $s }}" {{ $supplier->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="text-xs text-gray-600 hover:underline">Update</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">No suppliers registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
