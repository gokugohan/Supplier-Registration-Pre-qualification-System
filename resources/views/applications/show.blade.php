<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Application {{ $application->application_number }}
            </h2>
            <div class="flex items-center space-x-2">
                @if($application->status === 'draft' && auth()->user()->isSupplier())
                    @if($application->isFullyComplete())
                        <form method="POST" action="{{ route('applications.submit', $application) }}">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700"
                                onclick="return confirm('Submit this application? You will not be able to edit it afterwards.')">
                                Submit Application
                            </button>
                        </form>
                    @endif
                @endif

                @if((auth()->user()->canManageTenders() || auth()->user()->isAdmin()) && $application->status === 'submitted')
                    <form method="POST" action="{{ route('applications.status', $application) }}" class="flex items-center space-x-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="under_review">Mark Under Review</option>
                            <option value="compliant">Mark Compliant</option>
                            <option value="non_compliant">Mark Non-Compliant</option>
                        </select>
                        <button type="submit" class="px-3 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">Update</button>
                    </form>
                @endif

                @if(auth()->user()->isAdmin() && in_array($application->status, ['compliant', 'under_review']))
                    <form method="POST" action="{{ route('applications.approve', $application) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-purple-600 text-white text-sm rounded-md hover:bg-purple-700"
                                onclick="return confirm('Apply final evaluation decision?')">
                            Apply Final Decision
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md">{{ session('error') }}</div>
            @endif

            <!-- Status Overview -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">{{ $application->tender->reference_number ?? '' }}</p>
                        <h3 class="font-semibold text-gray-900">{{ $application->tender->title ?? 'N/A' }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $application->supplier->company_name ?? '' }}</p>
                    </div>
                    <div class="text-right">
                        @php
                            $statusColors = [
                                'draft' => 'bg-gray-100 text-gray-700',
                                'submitted' => 'bg-blue-100 text-blue-700',
                                'under_review' => 'bg-yellow-100 text-yellow-700',
                                'compliant' => 'bg-green-100 text-green-700',
                                'non_compliant' => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$application->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucwords(str_replace('_', ' ', $application->status)) }}
                        </span>
                        @if($application->submitted_at)
                            <p class="text-xs text-gray-400 mt-1">Submitted {{ $application->submitted_at->format('d M Y H:i') }}</p>
                        @endif
                        @if($application->total_score !== null)
                            <p class="text-sm font-semibold mt-1">Score: {{ $application->total_score }}/100</p>
                        @endif
                        @if($application->final_decision)
                            <p class="text-sm font-bold mt-1 {{ $application->final_decision === 'qualified' ? 'text-green-700' : 'text-red-700' }}">
                                Decision: {{ ucfirst($application->final_decision) }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Section Progress -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900">Application Sections</h3>
                    @php
                        $completedCount = count(array_filter($progress));
                        $totalCount = count($progress);
                    @endphp
                    <span class="text-sm text-gray-500">{{ $completedCount }} of {{ $totalCount }} sections complete</span>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 rounded-full h-2 mb-6">
                    <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ ($completedCount / $totalCount) * 100 }}%"></div>
                </div>

                @php
                    $sectionMeta = [
                        'applicant_info'        => ['label' => 'A. Applicant Information', 'route' => 'applications.sections.show', 'param' => 'applicant_info'],
                        'legal_docs'            => ['label' => 'B. Legal Documents', 'route' => 'applications.sections.show', 'param' => 'legal_docs'],
                        'financial_capacity'    => ['label' => 'C. Financial Capacity', 'route' => 'applications.sections.show', 'param' => 'financial_capacity'],
                        'technical_capacity'    => ['label' => 'D. Technical Capacity', 'route' => 'applications.sections.show', 'param' => 'technical_capacity'],
                        'past_experience'       => ['label' => 'E. Past Experience', 'route' => 'applications.sections.show', 'param' => 'past_experience'],
                        'key_personnel'         => ['label' => 'F. Key Personnel', 'route' => 'applications.sections.show', 'param' => 'key_personnel'],
                        'declarations'          => ['label' => 'G. Declarations', 'route' => 'applications.sections.show', 'param' => 'declarations'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($sectionMeta as $key => $meta)
                        <div class="flex items-center justify-between p-3 border rounded-lg {{ $progress[$key] ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                            <div class="flex items-center space-x-3">
                                @if($progress[$key])
                                    <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-gray-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                                <span class="text-sm {{ $progress[$key] ? 'text-green-700 font-medium' : 'text-gray-600' }}">{{ $meta['label'] }}</span>
                            </div>
                            @if($application->status === 'draft' && auth()->user()->isSupplier())
                                <a href="{{ route($meta['route'], [$application, $meta['param']]) }}"
                                   class="text-xs text-blue-600 hover:underline flex-shrink-0">
                                    {{ $progress[$key] ? 'Edit' : 'Complete' }}
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if($application->status === 'draft' && !$application->isFullyComplete() && auth()->user()->isSupplier())
                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-md text-sm text-yellow-700">
                        Complete all 7 sections to submit your application.
                    </div>
                @endif
            </div>

            <!-- Documents Summary (for officers/admins) -->
            @if(!auth()->user()->isSupplier() && !empty($documentStatus))
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Document Verification Status</h3>
                    @foreach($documentStatus as $section => $docs)
                        @if(!empty($docs))
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2 capitalize">{{ str_replace('_', ' ', $section) }}</h4>
                                <div class="space-y-2">
                                    @foreach($docs as $doc)
                                        <div class="flex items-center justify-between py-1.5 border-b border-gray-50 last:border-0">
                                            <div class="flex items-center space-x-2">
                                                @if($doc['uploaded'])
                                                    <svg class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                @else
                                                    <svg class="h-4 w-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                @endif
                                                <span class="text-sm text-gray-700">{{ $doc['label'] }}</span>
                                                @if($doc['required'])<span class="text-xs text-red-400">*</span>@endif
                                            </div>
                                            @if($doc['uploaded'] && $doc['document'])
                                                <div class="flex items-center space-x-2">
                                                    @php
                                                        $vc = match($doc['verification']) {
                                                            'verified' => 'text-green-700 bg-green-100',
                                                            'rejected' => 'text-red-700 bg-red-100',
                                                            default => 'text-yellow-700 bg-yellow-100',
                                                        };
                                                    @endphp
                                                    <span class="text-xs px-2 py-0.5 rounded-full {{ $vc }}">{{ ucfirst($doc['verification']) }}</span>
                                                    <a href="{{ route('documents.download', $doc['document']) }}" class="text-xs text-blue-600 hover:underline">Download</a>
                                                    @if($doc['verification'] === 'pending' && (auth()->user()->canManageTenders() || auth()->user()->isAdmin()))
                                                        <form method="POST" action="{{ route('documents.verify', $doc['document']) }}" class="inline">
                                                            @csrf
                                                            <input type="hidden" name="action" value="verify">
                                                            <button type="submit" class="text-xs text-green-600 hover:underline">Verify</button>
                                                        </form>
                                                        <form method="POST" action="{{ route('documents.verify', $doc['document']) }}" class="inline">
                                                            @csrf
                                                            <input type="hidden" name="action" value="reject">
                                                            <input type="hidden" name="rejection_reason" value="Document does not meet requirements">
                                                            <button type="submit" class="text-xs text-red-500 hover:underline">Reject</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            <!-- Evaluations (for officers/admins) -->
            @if(!auth()->user()->isSupplier() && $application->evaluations->isNotEmpty())
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900">Evaluations</h3>
                        <a href="{{ route('evaluations.summary', $application) }}" class="text-sm text-blue-600 hover:underline">View Summary</a>
                    </div>
                    <div class="space-y-3">
                        @foreach($application->evaluations as $eval)
                            <div class="flex items-center justify-between p-3 border border-gray-100 rounded-md">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $eval->evaluator->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst($eval->status) }}</p>
                                </div>
                                <div class="text-right">
                                    @if($eval->status === 'submitted')
                                        <p class="text-sm font-bold {{ $eval->pass_fail === 'pass' ? 'text-green-700' : 'text-red-700' }}">
                                            {{ ucfirst($eval->pass_fail) }} &bull; {{ $eval->total_score }}/100
                                        </p>
                                    @else
                                        <span class="text-xs text-gray-400">In progress</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
