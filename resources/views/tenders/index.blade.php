<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Open Pre-Qualification Tenders
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($tenders->isEmpty())
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Open Tenders</h3>
                    <p class="text-gray-500">There are no pre-qualification tenders open at this time. Check back later.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tenders as $tender)
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                        {{ $tender->category }}
                                    </span>
                                    <span class="text-xs text-gray-400">{{ $tender->reference_number }}</span>
                                </div>
                                <h3 class="font-semibold text-gray-900 text-sm leading-snug mb-2">{{ $tender->title }}</h3>
                                <p class="text-xs text-gray-500 mb-1">{{ $tender->procuring_entity }}</p>
                                @if($tender->budget_estimate)
                                    <p class="text-xs text-gray-500 mb-3">Budget: USD {{ number_format($tender->budget_estimate, 0) }}</p>
                                @endif

                                <div class="border-t border-gray-100 pt-3 mt-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs text-gray-400">Deadline</p>
                                            <p class="text-sm font-medium text-red-600">{{ $tender->prequalification_deadline->format('d M Y') }}</p>
                                            <p class="text-xs text-gray-400">{{ $tender->prequalification_deadline->diffForHumans() }}</p>
                                        </div>
                                        <a href="{{ route('tenders.show', $tender) }}"
                                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $tenders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
