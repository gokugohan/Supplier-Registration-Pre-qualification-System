<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section F: Key Personnel &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="keyPersonnel()">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'key_personnel'])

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
                                    <input type="hidden" name="section_type" value="key_personnel">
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

                <form method="POST" action="{{ route('applications.sections.update', [$application, 'key_personnel']) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-900">Key Personnel</h3>
                        <span class="text-xs text-gray-400" x-text="`${personnel.length} person(s) added`"></span>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(person, index) in personnel" :key="index">
                            <div class="border border-gray-200 rounded-lg p-4 relative">
                                <div class="absolute top-2 right-2">
                                    <button type="button" @click="personnel.splice(index, 1)"
                                            class="text-red-400 hover:text-red-600 text-xs">Remove</button>
                                </div>
                                <h4 class="text-sm font-medium text-gray-700 mb-3">Person <span x-text="index + 1"></span></h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Full Name *</label>
                                        <input type="text" :name="`personnel[${index}][name]`" x-model="person.name"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Role/Position *</label>
                                        <input type="text" :name="`personnel[${index}][role]`" x-model="person.role"
                                               placeholder="e.g. Project Manager" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Highest Qualification *</label>
                                        <input type="text" :name="`personnel[${index}][qualification]`" x-model="person.qualification"
                                               placeholder="e.g. BSc Civil Engineering" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Institution</label>
                                        <input type="text" :name="`personnel[${index}][institution]`" x-model="person.institution"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Years of Experience *</label>
                                        <input type="number" :name="`personnel[${index}][years_experience]`" x-model="person.years_experience"
                                               min="0" max="60" class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Nationality</label>
                                        <input type="text" :name="`personnel[${index}][nationality]`" x-model="person.nationality"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Professional License #</label>
                                        <input type="text" :name="`personnel[${index}][professional_license]`" x-model="person.professional_license"
                                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Employment Status *</label>
                                        <select :name="`personnel[${index}][is_full_time]`" x-model="person.is_full_time"
                                                class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                            <option value="1">Full-time</option>
                                            <option value="0">Part-time / Contract</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button type="button" @click="addPerson"
                            class="text-sm text-blue-600 hover:underline">+ Add Person</button>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('applications.sections.show', [$application, 'past_experience']) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            &larr; Section E
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Save &amp; Continue to Section G
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function keyPersonnel() {
            const saved = @json(old('personnel', $data['personnel'] ?? []));
            return {
                personnel: saved.length > 0 ? saved : [{
                    name: '', role: '', qualification: '', institution: '',
                    years_experience: 0, nationality: 'Timorese', professional_license: '', is_full_time: '1'
                }],
                addPerson() {
                    this.personnel.push({
                        name: '', role: '', qualification: '', institution: '',
                        years_experience: 0, nationality: 'Timorese', professional_license: '', is_full_time: '1'
                    });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
