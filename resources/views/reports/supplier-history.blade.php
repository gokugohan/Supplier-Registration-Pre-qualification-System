<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supplier History: {{ $supplier->company_name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Supplier Info -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400">NIF Number</p>
                        <p class="font-semibold text-gray-800">{{ $supplier->nif_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">District</p>
                        <p class="font-medium text-gray-800">{{ $supplier->address_district }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Total Applications</p>
                        <p class="font-bold text-2xl text-gray-800">{{ $supplier->applications->count() }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Status</p>
                        <p class="font-medium text-gray-800 capitalize">{{ $supplier->status }}</p>
                    </div>
                </div>
            </div>

            <!-- Application History -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Application History</h3>
                </div>
                @if($supplier->applications->isEmpty())
                    <div class="p-6 text-center text-gray-400">No applications submitted.</div>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Application #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tender</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Score</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Decision</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($supplier->applications as $app)
                                <tr>
                                    <td class="px-6 py-3 text-sm font-medium text-gray-800">{{ $app->application_number }}</td>
                                    <td class="px-6 py-3">
                                        <p class="text-sm text-gray-700">{{ Str::limit($app->tender->title ?? 'N/A', 45) }}</p>
                                        <p class="text-xs text-gray-400">{{ $app->tender->reference_number ?? '' }}</p>
                                    </td>
                                    <td class="px-6 py-3 text-sm capitalize text-gray-600">{{ $app->tender->category ?? '-' }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @if($app->total_score !== null)
                                            <span class="font-bold text-sm {{ $app->total_score >= 60 ? 'text-green-700' : 'text-red-600' }}">
                                                {{ $app->total_score }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($app->final_decision)
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $app->final_decision === 'qualified' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($app->final_decision) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">{{ ucwords(str_replace('_', ' ', $app->status)) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-500">
                                        {{ $app->submitted_at?->format('d M Y') ?? 'Draft' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <a href="{{ route('suppliers.show', $supplier) }}" class="inline-block px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                &larr; Back to Supplier
            </a>
        </div>
    </div>
</x-app-layout>
