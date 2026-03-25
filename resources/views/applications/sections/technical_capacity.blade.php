<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section D: Technical Capacity &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="techCapacity()">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'technical_capacity'])

            <!-- Document Upload -->
            @if(!empty($documents))
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h3 class="font-semibold text-gray-900 mb-3 text-sm">Supporting Documents</h3>
                    @foreach($documents as $doc)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-700">{{ $doc['label'] }} @if($doc['required'])<span class="text-red-500 text-xs">*</span>@endif</span>
                            <div class="flex items-center space-x-2">
                                @if($doc['uploaded'])
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Uploaded</span>
                                @endif
                                <form method="POST" action="{{ route('documents.store', $application) }}" enctype="multipart/form-data" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="hidden" name="section_type" value="technical_capacity">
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

                <form method="POST" action="{{ route('applications.sections.update', [$application, 'technical_capacity']) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <h3 class="font-semibold text-gray-900 border-b pb-2">Quality Management</h3>

                    <div>
                        <x-input-label value="Do you have a quality management/ISO certification? *" />
                        <div class="mt-1 flex items-center space-x-4">
                            <label class="flex items-center space-x-2">
                                <input type="radio" name="has_quality_system" value="1" x-model="hasQuality"
                                       {{ old('has_quality_system', $data['has_quality_system'] ?? '') == '1' ? 'checked' : '' }}
                                       class="text-blue-600" required />
                                <span class="text-sm">Yes</span>
                            </label>
                            <label class="flex items-center space-x-2">
                                <input type="radio" name="has_quality_system" value="0" x-model="hasQuality"
                                       {{ old('has_quality_system', $data['has_quality_system'] ?? '') == '0' ? 'checked' : '' }}
                                       class="text-blue-600" />
                                <span class="text-sm">No</span>
                            </label>
                        </div>
                    </div>

                    <div x-show="hasQuality === '1'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="quality_certification" value="Certification Type (e.g. ISO 9001)" />
                            <x-text-input id="quality_certification" name="quality_certification" type="text"
                                class="mt-1 block w-full"
                                value="{{ old('quality_certification', $data['quality_certification'] ?? '') }}" />
                        </div>
                        <div>
                            <x-input-label for="certification_expiry" value="Expiry Date" />
                            <x-text-input id="certification_expiry" name="certification_expiry" type="date"
                                class="mt-1 block w-full"
                                value="{{ old('certification_expiry', $data['certification_expiry'] ?? '') }}" />
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Facilities</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="workshop_area_m2" value="Workshop/Office Area (m²)" />
                            <x-text-input id="workshop_area_m2" name="workshop_area_m2" type="number" min="0"
                                class="mt-1 block w-full"
                                value="{{ old('workshop_area_m2', $data['workshop_area_m2'] ?? '') }}" />
                        </div>
                        <div>
                            <x-input-label value="Do you have a laboratory? *" />
                            <div class="mt-2 flex items-center space-x-4">
                                <label class="flex items-center space-x-2">
                                    <input type="radio" name="has_laboratory" value="1"
                                           {{ old('has_laboratory', $data['has_laboratory'] ?? '') == '1' ? 'checked' : '' }}
                                           class="text-blue-600" required />
                                    <span class="text-sm">Yes</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="radio" name="has_laboratory" value="0"
                                           {{ old('has_laboratory', $data['has_laboratory'] ?? '') == '0' ? 'checked' : '' }}
                                           class="text-blue-600" />
                                    <span class="text-sm">No</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Major Equipment</h3>

                    <div class="space-y-3">
                        <template x-for="(item, index) in equipment" :key="index">
                            <div class="grid grid-cols-3 gap-2 p-3 border border-gray-100 rounded-md relative">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Equipment Name *</label>
                                    <input type="text" :name="`major_equipment[${index}][name]`" x-model="item.name"
                                           class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Quantity *</label>
                                    <input type="number" :name="`major_equipment[${index}][quantity]`" x-model="item.quantity"
                                           min="1" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Ownership *</label>
                                    <select :name="`major_equipment[${index}][ownership]`" x-model="item.ownership"
                                            class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                        <option value="owned">Owned</option>
                                        <option value="leased">Leased</option>
                                        <option value="rented">Rented</option>
                                    </select>
                                </div>
                                <button type="button" @click="equipment.splice(index, 1)"
                                        class="absolute top-1 right-1 text-red-400 hover:text-red-600 text-xs">✕</button>
                            </div>
                        </template>
                        <button type="button" @click="addEquipment"
                                class="text-sm text-blue-600 hover:underline">+ Add Equipment</button>
                    </div>

                    <div>
                        <x-input-label for="technical_notes" value="Additional Technical Notes (optional)" />
                        <textarea id="technical_notes" name="technical_notes" rows="3"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('technical_notes', $data['technical_notes'] ?? '') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('applications.sections.show', [$application, 'financial_capacity']) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            &larr; Section C
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Save &amp; Continue to Section E
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function techCapacity() {
            return {
                hasQuality: '{{ old("has_quality_system", $data["has_quality_system"] ?? "0") }}',
                equipment: @json(old('major_equipment', $data['major_equipment'] ?? [['name'=>'','quantity'=>1,'ownership'=>'owned']])),
                addEquipment() {
                    this.equipment.push({ name: '', quantity: 1, ownership: 'owned' });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
