<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(auth()->user()->isSupplier())
                My Applications
            @else
                All Applications
            @endif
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Application #</th>
                            @if(!auth()->user()->isSupplier())
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                            @endif
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tender</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($applications as $app)
                            @php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-700',
                                    'submitted' => 'bg-blue-100 text-blue-700',
                                    'under_review' => 'bg-yellow-100 text-yellow-700',
                                    'compliant' => 'bg-green-100 text-green-700',
                                    'non_compliant' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $app->application_number }}</td>
                                @if(!auth()->user()->isSupplier())
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $app->supplier->company_name ?? 'N/A' }}</td>
                                @endif
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-700">{{ Str::limit($app->tender->title ?? 'N/A', 50) }}</p>
                                    <p class="text-xs text-gray-400">{{ $app->tender->reference_number ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-0.5 rounded-full {{ $statusColors[$app->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $app->submitted_at ? $app->submitted_at->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('applications.show', $app) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                        @if($app->status === 'under_review' && (auth()->user()->isEvaluator() || auth()->user()->isAdmin()))
                                            <a href="{{ route('evaluations.index', $app) }}" class="text-xs text-purple-600 hover:underline">Evaluate</a>
                                        @endif
                                        @if((auth()->user()->canManageTenders() || auth()->user()->isAdmin()) && $app->status !== 'draft')
                                            <a href="{{ route('evaluations.summary', $app) }}" class="text-xs text-green-600 hover:underline">Summary</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">No applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
