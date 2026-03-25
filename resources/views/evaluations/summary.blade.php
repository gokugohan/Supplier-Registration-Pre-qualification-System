<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Evaluation Summary: {{ $application->application_number }}
            </h2>
            @if(auth()->user()->isAdmin() && in_array($application->status, ['under_review', 'compliant']))
                <form method="POST" action="{{ route('applications.approve', $application) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white text-sm rounded-md hover:bg-purple-700"
                            onclick="return confirm('Apply final decision based on average scores?')">
                        Apply Final Decision
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Application Info -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400">Supplier</p>
                        <p class="font-semibold text-gray-800">{{ $application->supplier->company_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Tender</p>
                        <p class="font-medium text-gray-800">{{ $application->tender->reference_number ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Status</p>
                        <p class="font-medium text-gray-800">{{ ucwords(str_replace('_', ' ', $application->status)) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Final Decision</p>
                        @if($application->final_decision)
                            <p class="font-bold {{ $application->final_decision === 'qualified' ? 'text-green-700' : 'text-red-700' }}">
                                {{ ucfirst($application->final_decision) }}
                            </p>
                        @else
                            <p class="text-gray-400 text-sm">Pending</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Consolidated Score -->
            @if(!empty($result) && !isset($result['error']))
                <div class="bg-white rounded-lg shadow-sm p-6">
                    @php
                        $passFail = isset($result['is_qualified']) ? ($result['is_qualified'] ? 'pass' : 'fail') : null;
                        $legalOk = $result['legal_passed'] ?? false;
                        $totalScore = $result['total_score'] ?? 0;
                    @endphp
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900">Consolidated Score</h3>
                        @if($passFail !== null)
                            <span class="px-4 py-1.5 rounded-full text-sm font-bold {{ $passFail === 'pass' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ strtoupper($passFail) }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div class="text-center p-4 rounded-lg {{ $legalOk ? 'bg-green-50' : 'bg-red-50' }}">
                            <p class="text-xs text-gray-500 mb-1">Legal Compliance</p>
                            <p class="text-lg font-bold {{ $legalOk ? 'text-green-700' : 'text-red-700' }}">
                                {{ $legalOk ? 'PASS' : 'FAIL' }}
                            </p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-gray-50">
                            <p class="text-xs text-gray-500 mb-1">Total Score</p>
                            <p class="text-2xl font-bold {{ $totalScore >= 60 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($totalScore, 1) }}
                            </p>
                            <p class="text-xs text-gray-400">out of 100</p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-gray-50">
                            <p class="text-xs text-gray-500 mb-1">Evaluators</p>
                            <p class="text-2xl font-bold text-gray-700">{{ $result['evaluator_count'] ?? 0 }}</p>
                        </div>
                    </div>

                    @if(!empty($result['failed_criteria']))
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-xs text-red-600 font-medium mb-1">Failed minimum thresholds:</p>
                            <ul class="text-xs text-gray-600 list-disc list-inside">
                                @foreach($result['failed_criteria'] as $fc)
                                    <li>{{ $fc }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @elseif(isset($result['error']))
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-700">
                    {{ $result['error'] }}
                </div>
            @endif

            <!-- Individual Evaluations -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Individual Evaluator Scores</h3>
                </div>
                @if($application->evaluations->isEmpty())
                    <div class="p-6 text-center text-gray-400">No evaluations submitted yet.</div>
                @else
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Evaluator</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Legal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Result</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($application->evaluations as $eval)
                                <tr>
                                    <td class="px-6 py-3 text-sm text-gray-800">{{ $eval->evaluator->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs px-2 py-0.5 rounded-full {{ $eval->legal_compliance ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $eval->legal_compliance ? 'Pass' : 'Fail' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-sm font-bold {{ $eval->total_score >= 60 ? 'text-green-700' : 'text-red-600' }}">
                                        {{ $eval->total_score ?? '-' }}
                                    </td>
                                    <td class="px-6 py-3">
                                        @if($eval->pass_fail)
                                            <span class="text-xs px-2 py-0.5 rounded-full {{ $eval->pass_fail === 'pass' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ ucfirst($eval->pass_fail) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-xs text-gray-500 capitalize">{{ $eval->status }}</td>
                                    <td class="px-6 py-3 text-xs text-gray-500">{{ $eval->submitted_at?->format('d M Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('applications.show', $application) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                    Back to Application
                </a>
                <a href="{{ route('reports.tender', $application->tender) }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                    View Tender Report
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
