<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evaluator Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <p class="text-sm font-medium text-gray-500">Pending Evaluations</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $pendingEvaluations->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <p class="text-sm font-medium text-gray-500">Submitted Evaluations</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $submittedEvaluations }}</p>
                </div>
            </div>

            <!-- Pending Evaluations Queue -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Applications Awaiting Your Evaluation</h3>
                </div>
                @if($pendingEvaluations->isEmpty())
                    <div class="p-6 text-center text-gray-400">
                        <svg class="h-12 w-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p>No pending evaluations. All caught up!</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($pendingEvaluations as $app)
                            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 text-sm">{{ $app->supplier->company_name ?? 'Unknown Supplier' }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $app->application_number }} &bull;
                                        {{ $app->tender->title ?? '' }} &bull;
                                        Submitted {{ $app->submitted_at?->format('d M Y') ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="mt-2 sm:mt-0">
                                    <a href="{{ route('evaluations.index', $app) }}"
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                                        Start Evaluation
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
