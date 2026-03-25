<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Company Profile
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md">
                    <p class="font-medium mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-sm space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$supplier->exists)
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4 text-sm text-blue-700">
                    Please complete your company profile to apply for pre-qualification tenders.
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm p-6">
                <form method="POST" action="{{ route('supplier.profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <h3 class="font-semibold text-gray-900 border-b pb-2">Company Information</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="company_name" value="Registered Company Name *" />
                            <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full"
                                value="{{ old('company_name', $supplier->company_name ?? '') }}" required />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="trading_name" value="Trading Name (if different)" />
                            <x-text-input id="trading_name" name="trading_name" type="text" class="mt-1 block w-full"
                                value="{{ old('trading_name', $supplier->trading_name ?? '') }}" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="nif_number" value="NIF Number * (9 digits)" />
                            <x-text-input id="nif_number" name="nif_number" type="text" class="mt-1 block w-full"
                                value="{{ old('nif_number', $supplier->nif_number ?? '') }}"
                                placeholder="123456789" maxlength="9" pattern="\d{9}" required />
                            <x-input-error :messages="$errors->get('nif_number')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="sorca_number" value="SORCA Registration Number" />
                            <x-text-input id="sorca_number" name="sorca_number" type="text" class="mt-1 block w-full"
                                value="{{ old('sorca_number', $supplier->sorca_number ?? '') }}" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="business_type" value="Business Type *" />
                            <select id="business_type" name="business_type" required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @foreach(['local' => 'Local Company', 'foreign_registered' => 'Foreign Registered', 'joint_venture' => 'Joint Venture'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('business_type', $supplier->business_type ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('business_type')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="established_year" value="Year Established *" />
                            <x-text-input id="established_year" name="established_year" type="number" class="mt-1 block w-full"
                                value="{{ old('established_year', $supplier->established_year ?? '') }}"
                                min="1975" max="{{ date('Y') }}" required />
                            <x-input-error :messages="$errors->get('established_year')" class="mt-2" />
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Address</h3>

                    <div>
                        <x-input-label for="address_street" value="Street Address *" />
                        <x-text-input id="address_street" name="address_street" type="text" class="mt-1 block w-full"
                            value="{{ old('address_street', $supplier->address_street ?? '') }}" required />
                        <x-input-error :messages="$errors->get('address_street')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="address_suco" value="Suco/Village" />
                            <x-text-input id="address_suco" name="address_suco" type="text" class="mt-1 block w-full"
                                value="{{ old('address_suco', $supplier->address_suco ?? '') }}" />
                        </div>
                        <div>
                            <x-input-label for="address_district" value="District *" />
                            <select id="address_district" name="address_district" required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Select district...</option>
                                @foreach(\App\Models\Supplier::$districts as $district)
                                    <option value="{{ $district }}" {{ old('address_district', $supplier->address_district ?? '') === $district ? 'selected' : '' }}>{{ $district }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('address_district')" class="mt-2" />
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 border-b pb-2 mt-4">Contact Details</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="phone" value="Phone *" />
                            <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full"
                                value="{{ old('phone', $supplier->phone ?? '') }}" placeholder="+670 123 4567" required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Company Email *" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                value="{{ old('email', $supplier->email ?? '') }}" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="website" value="Website (optional)" />
                            <x-text-input id="website" name="website" type="url" class="mt-1 block w-full"
                                value="{{ old('website', $supplier->website ?? '') }}" placeholder="https://..." />
                        </div>
                        <div>
                            <x-input-label for="number_of_employees" value="Number of Employees *" />
                            <x-text-input id="number_of_employees" name="number_of_employees" type="number" class="mt-1 block w-full"
                                value="{{ old('number_of_employees', $supplier->number_of_employees ?? '') }}" min="1" required />
                            <x-input-error :messages="$errors->get('number_of_employees')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Save Company Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
