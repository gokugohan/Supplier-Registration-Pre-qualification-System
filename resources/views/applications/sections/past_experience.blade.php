<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section E: Past Experience &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="pastExperience()">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'past_experience'])

            <!-- Document Upload -->
            @if(!empty($documents))
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h3 class="font-semibold text-gray-900 mb-3 text-sm">Supporting Documents</h3>
                    @foreach($documents as $doc)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-700">{{ $doc['label'] }} @if($doc['required'])<span class="text-red-500 text-xs">*</span>@endif</span>
                            <div class="flex items-center space-x-2">
                                @if($doc['uploaded'])<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Uploaded</span>@endif
                                <form method="POST" action="{{ route('documents.store', $application) }}" enctype="multipart/form-data" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="hidden" name="section_type" value="past_experience">
                                    <input type="hidden" name="document_type" value="{{ $doc['type'] }}">
                                    <input type="hidden" name="document_label" value="{{ $doc['label'] }}">
                                    <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="text-xs text-gray-500 w-40">
                                    <button type="submit" class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Upload</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm p-6">
                @php $data = $sectionData?->data ?? []; @endphp

                <form method="POST" action="{{ route('applications.sections.update', [$application, 'past_experience']) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-gray-900">Relevant Contracts (last 5 years)</h3>
                        <span class="text-xs text-gray-400" x-text="`${contracts.length} contract(s) added`"></span>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(contract, index) in contracts" :key="index">
                            <div class="border border-gray-200 rounded-lg p-4 relative">
                                <div class="absolute top-2 right-2">
                                    <button type="button" @click="contracts.splice(index, 1)"
                                            class="text-red-400 hover:text-red-600 text-xs">Remove</button>
                                </div>
                                <h4 class="text-sm font-medium text-gray-700 mb-3">Contract <span x-text="index + 1"></span></h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Client Name *</label>
                                        <input type="text" :name="`contracts[${index}][client_name]`" x-model="contract.client_name"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Client Country *</label>
                                        <input type="text" :name="`contracts[${index}][client_country]`" x-model="contract.client_country"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs text-gray-500 mb-1">Contract Description *</label>
                                        <textarea :name="`contracts[${index}][contract_description]`" x-model="contract.contract_description"
                                                  rows="2" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Contract Value (USD) *</label>
                                        <input type="number" :name="`contracts[${index}][contract_value]`" x-model="contract.contract_value"
                                               min="0" step="0.01" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Your Role *</label>
                                        <input type="text" :name="`contracts[${index}][your_role]`" x-model="contract.your_role"
                                               placeholder="e.g. Main Contractor" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Start Date *</label>
                                        <input type="date" :name="`contracts[${index}][start_date]`" x-model="contract.start_date"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Completion Date *</label>
                                        <input type="date" :name="`contracts[${index}][completion_date]`" x-model="contract.completion_date"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Client Contact Name *</label>
                                        <input type="text" :name="`contracts[${index}][client_contact_name]`" x-model="contract.client_contact_name"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Client Contact Phone *</label>
                                        <input type="tel" :name="`contracts[${index}][client_contact_phone]`" x-model="contract.client_contact_phone"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Client Contact Email</label>
                                        <input type="email" :name="`contracts[${index}][client_contact_email]`" x-model="contract.client_contact_email"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button type="button" @click="addContract"
                            class="text-sm text-blue-600 hover:underline">+ Add Contract</button>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('applications.sections.show', [$application, 'technical_capacity']) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            &larr; Section D
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Save &amp; Continue to Section F
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function pastExperience() {
            const saved = @json(old('contracts', $data['contracts'] ?? []));
            return {
                contracts: saved.length > 0 ? saved : [{
                    client_name: '', client_country: 'Timor-Leste', contract_description: '',
                    contract_value: '', your_role: '', start_date: '', completion_date: '',
                    client_contact_name: '', client_contact_phone: '', client_contact_email: ''
                }],
                addContract() {
                    this.contracts.push({
                        client_name: '', client_country: 'Timor-Leste', contract_description: '',
                        contract_value: '', your_role: '', start_date: '', completion_date: '',
                        client_contact_name: '', client_contact_phone: '', client_contact_email: ''
                    });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
