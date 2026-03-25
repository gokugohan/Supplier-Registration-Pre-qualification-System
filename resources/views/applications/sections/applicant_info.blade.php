<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section A: Applicant Information &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Progress -->
            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'applicant_info'])

            <div class="bg-white rounded-lg shadow-sm p-6">
                <form method="POST" action="{{ route('applications.sections.update', [$application, 'applicant_info']) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    @php $data = $sectionData?->data ?? []; @endphp

                    <h3 class="font-semibold text-gray-900 border-b pb-2">Company Information</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="company_name" value="Company Name *" />
                            <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full"
                                value="{{ old('company_name', $data['company_name'] ?? '') }}" required />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="trading_name" value="Trading Name (if different)" />
                            <x-text-input id="trading_name" name="trading_name" type="text" class="mt-1 block w-full"
                                value="{{ old('trading_name', $data['trading_name'] ?? '') }}" />
                            <x-input-error :messages="$errors->get('trading_name')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="nif_number" value="NIF Number * (9 digits)" />
                            <x-text-input id="nif_number" name="nif_number" type="text" class="mt-1 block w-full"
                                value="{{ old('nif_number', $data['nif_number'] ?? '') }}"
                                placeholder="123456789" maxlength="9" required />
                            <x-input-error :messages="$errors->get('nif_number')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="sorca_number" value="SORCA Registration Number" />
                            <x-text-input id="sorca_number" name="sorca_number" type="text" class="mt-1 block w-full"
                                value="{{ old('sorca_number', $data['sorca_number'] ?? '') }}" />
                            <x-input-error :messages="$errors->get('sorca_number')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="business_type" value="Business Type *" />
                            <select id="business_type" name="business_type" required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Select...</option>
                                @foreach(['local' => 'Local Company', 'foreign_registered' => 'Foreign Registered', 'joint_venture' => 'Joint Venture'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('business_type', $data['business_type'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('business_type')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="established_year" value="Year Established *" />
                            <x-text-input id="established_year" name="established_year" type="number" class="mt-1 block w-full"
                                value="{{ old('established_year', $data['established_year'] ?? '') }}"
                                min="1975" max="{{ date('Y') }}" required />
                            <x-input-error :messages="$errors->get('established_year')" class="mt-2" />
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Registered Address</h3>

                    <div>
                        <x-input-label for="address_street" value="Street Address *" />
                        <x-text-input id="address_street" name="address_street" type="text" class="mt-1 block w-full"
                            value="{{ old('address_street', $data['address_street'] ?? '') }}" required />
                        <x-input-error :messages="$errors->get('address_street')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="address_suco" value="Suco/Village" />
                            <x-text-input id="address_suco" name="address_suco" type="text" class="mt-1 block w-full"
                                value="{{ old('address_suco', $data['address_suco'] ?? '') }}" />
                        </div>
                        <div>
                            <x-input-label for="address_district" value="District *" />
                            <select id="address_district" name="address_district" required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Select district...</option>
                                @foreach(\App\Models\Supplier::$districts as $district)
                                    <option value="{{ $district }}" {{ old('address_district', $data['address_district'] ?? '') === $district ? 'selected' : '' }}>{{ $district }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('address_district')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="address_country" value="Country *" />
                            <x-text-input id="address_country" name="address_country" type="text" class="mt-1 block w-full"
                                value="{{ old('address_country', $data['address_country'] ?? 'Timor-Leste') }}" required />
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Contact Information</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="phone" value="Phone *" />
                            <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full"
                                value="{{ old('phone', $data['phone'] ?? '') }}" placeholder="+670 123 4567" required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="fax" value="Fax" />
                            <x-text-input id="fax" name="fax" type="tel" class="mt-1 block w-full"
                                value="{{ old('fax', $data['fax'] ?? '') }}" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email Address *" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                value="{{ old('email', $data['email'] ?? '') }}" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="website" value="Website" />
                            <x-text-input id="website" name="website" type="url" class="mt-1 block w-full"
                                value="{{ old('website', $data['website'] ?? '') }}" placeholder="https://..." />
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="number_of_employees" value="Number of Employees *" />
                        <x-text-input id="number_of_employees" name="number_of_employees" type="number" class="mt-1 block w-48"
                            value="{{ old('number_of_employees', $data['number_of_employees'] ?? '') }}" min="1" required />
                        <x-input-error :messages="$errors->get('number_of_employees')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('applications.show', $application) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            Back to Overview
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Save &amp; Continue to Section B
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
