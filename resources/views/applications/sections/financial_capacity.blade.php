<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section C: Financial Capacity &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'financial_capacity'])

            <!-- Document Upload Section -->
            @if(!empty($documents))
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h3 class="font-semibold text-gray-900 mb-3 text-sm">Required Financial Documents</h3>
                    @foreach($documents as $doc)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <div class="flex-1">
                                <span class="text-sm text-gray-700">{{ $doc['label'] }}</span>
                                @if($doc['required'])<span class="text-red-500 ml-1 text-xs">*</span>@endif
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($doc['uploaded'])
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Uploaded</span>
                                    <a href="{{ route('documents.download', $doc['document']) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                @endif
                                <form method="POST" action="{{ route('documents.store', $application) }}" enctype="multipart/form-data" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="hidden" name="section_type" value="financial_capacity">
                                    <input type="hidden" name="document_type" value="{{ $doc['type'] }}">
                                    <input type="hidden" name="document_label" value="{{ $doc['label'] }}">
                                    <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="text-xs text-gray-500 w-40">
                                    <button type="submit" class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                        {{ $doc['uploaded'] ? 'Replace' : 'Upload' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm p-6">
                <form method="POST" action="{{ route('applications.sections.update', [$application, 'financial_capacity']) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    @php $data = $sectionData?->data ?? []; @endphp

                    <h3 class="font-semibold text-gray-900 border-b pb-2">Annual Turnover (Last 3 Years, USD)</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach([1 => date('Y') - 1, 2 => date('Y') - 2, 3 => date('Y') - 3] as $i => $year)
                            <div>
                                <x-input-label for="annual_turnover_y{{ $i }}" value="Year {{ $year }} *" />
                                <x-text-input id="annual_turnover_y{{ $i }}" name="annual_turnover_y{{ $i }}"
                                    type="number" step="0.01" min="0" class="mt-1 block w-full"
                                    value="{{ old('annual_turnover_y'.$i, $data['annual_turnover_y'.$i] ?? '') }}"
                                    placeholder="e.g. 500000" required />
                                <x-input-error :messages="$errors->get('annual_turnover_y'.$i)" class="mt-2" />
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <x-input-label for="net_worth" value="Net Worth / Total Equity (USD) *" />
                        <x-text-input id="net_worth" name="net_worth" type="number" step="0.01"
                            class="mt-1 block w-full sm:w-64"
                            value="{{ old('net_worth', $data['net_worth'] ?? '') }}" required />
                        <x-input-error :messages="$errors->get('net_worth')" class="mt-2" />
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Banking Information</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="bank_name" value="Bank Name *" />
                            <x-text-input id="bank_name" name="bank_name" type="text" class="mt-1 block w-full"
                                value="{{ old('bank_name', $data['bank_name'] ?? '') }}" required />
                            <x-input-error :messages="$errors->get('bank_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="bank_account_number" value="Account Number *" />
                            <x-text-input id="bank_account_number" name="bank_account_number" type="text" class="mt-1 block w-full"
                                value="{{ old('bank_account_number', $data['bank_account_number'] ?? '') }}" required />
                            <x-input-error :messages="$errors->get('bank_account_number')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="bank_branch" value="Branch (optional)" />
                            <x-text-input id="bank_branch" name="bank_branch" type="text" class="mt-1 block w-full"
                                value="{{ old('bank_branch', $data['bank_branch'] ?? '') }}" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="has_credit_line" value="Do you have a bank credit line? *" />
                        <div class="mt-1 flex items-center space-x-4">
                            <label class="flex items-center space-x-2">
                                <input type="radio" name="has_credit_line" value="1"
                                       {{ old('has_credit_line', $data['has_credit_line'] ?? '') == '1' ? 'checked' : '' }}
                                       class="text-blue-600" required />
                                <span class="text-sm">Yes</span>
                            </label>
                            <label class="flex items-center space-x-2">
                                <input type="radio" name="has_credit_line" value="0"
                                       {{ old('has_credit_line', $data['has_credit_line'] ?? '') == '0' ? 'checked' : '' }}
                                       class="text-blue-600" />
                                <span class="text-sm">No</span>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('has_credit_line')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="credit_line_amount" value="Credit Line Amount (USD, if applicable)" />
                        <x-text-input id="credit_line_amount" name="credit_line_amount" type="number" step="0.01" min="0"
                            class="mt-1 block w-full sm:w-64"
                            value="{{ old('credit_line_amount', $data['credit_line_amount'] ?? '') }}" />
                        <x-input-error :messages="$errors->get('credit_line_amount')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="financial_notes" value="Additional Notes (optional)" />
                        <textarea id="financial_notes" name="financial_notes" rows="3"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('financial_notes', $data['financial_notes'] ?? '') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('applications.sections.show', [$application, 'legal_docs']) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            &larr; Section B
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Save &amp; Continue to Section D
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
