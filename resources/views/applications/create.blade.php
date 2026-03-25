<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Start Pre-Qualification Application
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Tender Summary -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-1">{{ $tender->title }}</h3>
                <p class="text-sm text-gray-500 mb-3">{{ $tender->reference_number }} &bull; {{ ucfirst($tender->category) }}</p>
                <div class="flex items-center space-x-4 text-sm">
                    <div>
                        <span class="text-gray-400">Deadline:</span>
                        <span class="font-medium text-red-600 ml-1">{{ $tender->prequalification_deadline->format('d M Y H:i') }}</span>
                    </div>
                    @if($tender->budget_estimate)
                        <div>
                            <span class="text-gray-400">Budget:</span>
                            <span class="font-medium text-gray-700 ml-1">USD {{ number_format($tender->budget_estimate, 0) }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Applicant Summary -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Your Company</h3>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-xs text-gray-400">Company Name</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->company_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">NIF Number</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->nif_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">District</dt>
                        <dd class="font-medium text-gray-800">{{ $supplier->address_district }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Status</dt>
                        <dd class="font-medium text-gray-800 capitalize">{{ $supplier->status }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Application Sections Info -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Application Process</h3>
                <p class="text-sm text-gray-600 mb-4">Your application consists of 7 sections that must all be completed before submission.</p>
                <ol class="space-y-2">
                    @foreach([
                        ['Section A', 'Applicant Information', 'Company and contact details'],
                        ['Section B', 'Legal Documents', 'Upload SORCA, NIF, tax clearance certificates'],
                        ['Section C', 'Financial Capacity', 'Audited accounts and banking information'],
                        ['Section D', 'Technical Capacity', 'Equipment, facilities, and quality systems'],
                        ['Section E', 'Past Experience', 'Relevant contracts from the past 5 years'],
                        ['Section F', 'Key Personnel', 'Qualifications of key staff'],
                        ['Section G', 'Declarations', 'Compliance declarations and sign-off'],
                    ] as [$code, $name, $desc])
                        <li class="flex items-start space-x-3">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">{{ substr($code, -1) }}</span>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $name }}</p>
                                <p class="text-xs text-gray-500">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <!-- Confirm and Start -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <form method="POST" action="{{ route('applications.store', $tender) }}">
                    @csrf
                    <p class="text-sm text-gray-600 mb-4">
                        By starting this application, you confirm that your company meets the eligibility requirements and that you will provide true and accurate information.
                    </p>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('tenders.show', $tender) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            Back to Tender
                        </a>
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                            Start Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
