<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section G: Declarations &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md">
                    <p class="font-medium">Please correct the following errors:</p>
                    <ul class="mt-1 list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'declarations'])

            <!-- Document Upload -->
            @if(!empty($documents))
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h3 class="font-semibold text-gray-900 mb-3 text-sm">Required Documents</h3>
                    @foreach($documents as $doc)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-700">{{ $doc['label'] }} @if($doc['required'])<span class="text-red-500 text-xs">*</span>@endif</span>
                            <div class="flex items-center space-x-2">
                                @if($doc['uploaded'])<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Uploaded</span>@endif
                                <form method="POST" action="{{ route('documents.store', $application) }}" enctype="multipart/form-data" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="hidden" name="section_type" value="declarations">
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

                <form method="POST" action="{{ route('applications.sections.update', [$application, 'declarations']) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 text-sm text-yellow-800">
                        <strong>Important:</strong> By completing this section, you are making legally binding declarations on behalf of your company. Providing false information may result in disqualification and legal action.
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2">Required Declarations</h3>

                    <div class="space-y-3">
                        @php
                            $declarations = [
                                ['name' => 'declare_no_corruption', 'text' => 'I/We declare that this company has not been convicted of corruption, bribery, fraud, or any related offence, and will not engage in corrupt practices in relation to this pre-qualification.'],
                                ['name' => 'declare_no_conflict', 'text' => 'I/We declare that there is no conflict of interest in submitting this pre-qualification application.'],
                                ['name' => 'declare_not_debarred', 'text' => 'I/We declare that this company has not been debarred from participating in public procurement in Timor-Leste or any other jurisdiction.'],
                                ['name' => 'declare_info_true', 'text' => 'I/We declare that all information, documents, and statements provided in this application are true, accurate, and complete to the best of our knowledge.'],
                                ['name' => 'declare_no_bankruptcy', 'text' => 'I/We declare that this company is not subject to bankruptcy proceedings, insolvency, or winding-up orders.'],
                            ];
                        @endphp
                        @foreach($declarations as $decl)
                            <label class="flex items-start space-x-3 cursor-pointer">
                                <input type="checkbox" name="{{ $decl['name'] }}" value="1"
                                       {{ old($decl['name'], $data[$decl['name']] ?? false) ? 'checked' : '' }}
                                       class="mt-0.5 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" required />
                                <span class="text-sm text-gray-700">{{ $decl['text'] }}</span>
                            </label>
                        @endforeach
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Signatory Details</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="signatory_name" value="Signatory Name *" />
                            <x-text-input id="signatory_name" name="signatory_name" type="text" class="mt-1 block w-full"
                                value="{{ old('signatory_name', $data['signatory_name'] ?? '') }}"
                                placeholder="Full legal name" required />
                            <x-input-error :messages="$errors->get('signatory_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="signatory_position" value="Position/Title *" />
                            <x-text-input id="signatory_position" name="signatory_position" type="text" class="mt-1 block w-full"
                                value="{{ old('signatory_position', $data['signatory_position'] ?? '') }}"
                                placeholder="e.g. Managing Director" required />
                            <x-input-error :messages="$errors->get('signatory_position')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="signature_date" value="Date of Signature *" />
                            <x-text-input id="signature_date" name="signature_date" type="date" class="mt-1 block w-full"
                                value="{{ old('signature_date', $data['signature_date'] ?? date('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}" required />
                            <x-input-error :messages="$errors->get('signature_date')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('applications.sections.show', [$application, 'key_personnel']) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            &larr; Section F
                        </a>
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                            Complete Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
