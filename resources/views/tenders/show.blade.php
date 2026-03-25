<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tender Details
            </h2>
            @auth
                @if(auth()->user()->canManageTenders() || auth()->user()->isAdmin())
                    <div class="flex space-x-2">
                        @if($tender->status === 'draft')
                            <a href="{{ route('tenders.edit', $tender) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">Edit</a>
                            <form method="POST" action="{{ route('tenders.publish', $tender) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700">Publish</button>
                            </form>
                        @elseif($tender->status === 'published')
                            <form method="POST" action="{{ route('tenders.close', $tender) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700"
                                        onclick="return confirm('Close this tender?')">Close Tender</button>
                            </form>
                        @endif
                    </div>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Status Banner -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <span class="text-sm text-gray-500">{{ $tender->reference_number }}</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize
                                {{ $tender->status === 'published' ? 'bg-green-100 text-green-800' :
                                   ($tender->status === 'draft' ? 'bg-gray-100 text-gray-700' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($tender->status) }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                {{ $tender->category }}
                            </span>
                        </div>
                        <h1 class="text-xl font-bold text-gray-900">{{ $tender->title }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ $tender->procuring_entity }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        @if($tender->budget_estimate)
                            <p class="text-xs text-gray-400">Estimated Budget</p>
                            <p class="text-lg font-semibold text-gray-800">USD {{ number_format($tender->budget_estimate, 0) }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Deadlines + Key Info -->
                <div class="space-y-4">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <h3 class="font-semibold text-gray-900 mb-3 text-sm">Key Dates</h3>
                        <dl class="space-y-2">
                            <div>
                                <dt class="text-xs text-gray-500">Pre-Qualification Deadline</dt>
                                <dd class="text-sm font-medium text-red-600">{{ $tender->prequalification_deadline->format('d M Y H:i') }}</dd>
                                <dd class="text-xs text-gray-400">{{ $tender->prequalification_deadline->diffForHumans() }}</dd>
                            </div>
                            @if($tender->tender_deadline)
                                <div class="pt-2 border-t border-gray-50">
                                    <dt class="text-xs text-gray-500">Tender Submission Deadline</dt>
                                    <dd class="text-sm font-medium text-gray-700">{{ $tender->tender_deadline->format('d M Y') }}</dd>
                                </div>
                            @endif
                            @if($tender->published_at)
                                <div class="pt-2 border-t border-gray-50">
                                    <dt class="text-xs text-gray-500">Published On</dt>
                                    <dd class="text-sm text-gray-700">{{ $tender->published_at->format('d M Y') }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Evaluation Criteria -->
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <h3 class="font-semibold text-gray-900 mb-3 text-sm">Evaluation Criteria</h3>
                        @if($tender->evaluationCriteria->isEmpty())
                            <p class="text-xs text-gray-400">No criteria defined.</p>
                        @else
                            <ul class="space-y-2">
                                @foreach($tender->evaluationCriteria as $c)
                                    <li class="flex items-center justify-between">
                                        <span class="text-xs text-gray-600">{{ $c->name }}</span>
                                        @if($c->criteria_type === 'pass_fail')
                                            <span class="text-xs bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">Pass/Fail</span>
                                        @else
                                            <span class="text-xs bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded">{{ $c->max_score }} pts</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- Description + Actions -->
                <div class="md:col-span-2 space-y-4">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="font-semibold text-gray-900 mb-3">Description</h3>
                        <div class="prose prose-sm max-w-none text-gray-600 whitespace-pre-wrap">{{ $tender->description }}</div>
                    </div>

                    @auth
                        @if(auth()->user()->isSupplier())
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="font-semibold text-gray-900 mb-3">Application</h3>
                                @if($userApplication)
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-600">You have already applied to this tender.</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $userApplication->application_number }} &bull; Status: {{ ucwords(str_replace('_', ' ', $userApplication->status)) }}</p>
                                        </div>
                                        <a href="{{ route('applications.show', $userApplication) }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">View Application</a>
                                    </div>
                                @elseif($tender->isOpen())
                                    <p class="text-sm text-gray-600 mb-4">This tender is open for pre-qualification applications. Click below to start your application.</p>
                                    <form method="POST" action="{{ route('applications.store', $tender) }}">
                                        @csrf
                                        <button type="submit" class="px-6 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                                            Start Application
                                        </button>
                                    </form>
                                @else
                                    <div class="bg-gray-50 rounded-md p-4 text-sm text-gray-500">
                                        This tender is no longer accepting applications.
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if(auth()->user()->canManageTenders() || auth()->user()->isAdmin())
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="font-semibold text-gray-900 mb-3">Applications ({{ $tender->applications->count() }})</h3>
                                @if($tender->applications->isEmpty())
                                    <p class="text-sm text-gray-400">No applications yet.</p>
                                @else
                                    <div class="space-y-2">
                                        @foreach($tender->applications->take(5) as $app)
                                            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                                <span class="text-sm text-gray-700">{{ $app->supplier->company_name ?? 'N/A' }}</span>
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $app->status)) }}</span>
                                                    <a href="{{ route('applications.show', $app) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($tender->applications->count() > 5)
                                        <a href="{{ route('applications.index') }}?tender={{ $tender->id }}" class="text-sm text-blue-600 hover:underline mt-2 block">
                                            View all {{ $tender->applications->count() }} applications
                                        </a>
                                    @endif
                                @endif
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
