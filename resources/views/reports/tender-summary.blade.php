<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tender Report: {{ $tender->reference_number }}
            </h2>
            <a href="{{ route('reports.tender.export', $tender) }}"
               class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                Export PDF
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Tender Summary -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $tender->title }}</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400">Reference</p>
                        <p class="font-medium">{{ $tender->reference_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Category</p>
                        <p class="font-medium capitalize">{{ $tender->category }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Status</p>
                        <p class="font-medium capitalize">{{ $tender->status }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Applications</p>
                        <p class="font-medium">{{ $tender->applications->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Pre-Qualification Results</h3>
                </div>
                @if($tender->applications->isEmpty())
                    <div class="p-6 text-center text-gray-400">No applications received for this tender.</div>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Application #</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Legal</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Avg Score</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Evaluators</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Result</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Final Decision</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($tender->applications as $app)
                                @php $result = $applicationResults[$app->id] ?? []; @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $app->supplier->company_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $app->application_number }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @if(isset($result['legal_passed']))
                                            <span class="text-xs px-2 py-0.5 rounded-full {{ $result['legal_passed'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $result['legal_passed'] ? 'Pass' : 'Fail' }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if(isset($result['total_score']))
                                            <span class="text-sm font-bold {{ $result['total_score'] >= 60 ? 'text-green-700' : 'text-red-600' }}">
                                                {{ number_format($result['total_score'], 1) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">No evaluations</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center text-sm text-gray-600">{{ $result['evaluator_count'] ?? 0 }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @if(isset($result['is_qualified']))
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $result['is_qualified'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $result['is_qualified'] ? 'PASS' : 'FAIL' }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($app->final_decision)
                                            <span class="text-xs font-bold {{ $app->final_decision === 'qualified' ? 'text-green-700' : 'text-red-700' }}">
                                                {{ ucfirst($app->final_decision) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('applications.show', $app) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                            <a href="{{ route('evaluations.summary', $app) }}" class="text-xs text-purple-600 hover:underline">Eval</a>
                                        </div>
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
