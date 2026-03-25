<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create New Tender
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-6">

                <form method="POST" action="{{ route('tenders.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Tender Title *" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                            value="{{ old('title') }}" placeholder="e.g. Construction of Rural Health Post in Ainaro District" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Description *" />
                        <textarea id="description" name="description" rows="6"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            placeholder="Detailed description of the scope of work, requirements, and objectives..."
                            required>{{ old('description') }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">Minimum 50 characters.</p>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="category" value="Category *" />
                            <select id="category" name="category" required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Select category...</option>
                                <option value="works" {{ old('category') === 'works' ? 'selected' : '' }}>Works</option>
                                <option value="goods" {{ old('category') === 'goods' ? 'selected' : '' }}>Goods</option>
                                <option value="services" {{ old('category') === 'services' ? 'selected' : '' }}>Services</option>
                                <option value="consultancy" {{ old('category') === 'consultancy' ? 'selected' : '' }}>Consultancy</option>
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="procuring_entity" value="Procuring Entity *" />
                            <x-text-input id="procuring_entity" name="procuring_entity" type="text" class="mt-1 block w-full"
                                value="{{ old('procuring_entity', 'CNA - Comissão Nacional de Aprovisionamento') }}" required />
                            <x-input-error :messages="$errors->get('procuring_entity')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="prequalification_deadline" value="Pre-Qualification Deadline *" />
                            <x-text-input id="prequalification_deadline" name="prequalification_deadline"
                                type="datetime-local" class="mt-1 block w-full"
                                value="{{ old('prequalification_deadline') }}" required />
                            <x-input-error :messages="$errors->get('prequalification_deadline')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="tender_deadline" value="Tender Submission Deadline (optional)" />
                            <x-text-input id="tender_deadline" name="tender_deadline"
                                type="datetime-local" class="mt-1 block w-full"
                                value="{{ old('tender_deadline') }}" />
                            <x-input-error :messages="$errors->get('tender_deadline')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="budget_estimate" value="Estimated Budget (USD, optional)" />
                        <x-text-input id="budget_estimate" name="budget_estimate" type="number" step="0.01" min="0"
                            class="mt-1 block w-full" value="{{ old('budget_estimate') }}" placeholder="e.g. 500000" />
                        <x-input-error :messages="$errors->get('budget_estimate')" class="mt-2" />
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-md p-4 text-sm text-blue-700">
                        <strong>Note:</strong> After creating, the tender will be saved as a <em>draft</em>.
                        Standard evaluation criteria (Legal Compliance, Financial Capacity, Technical Capacity, Past Experience, Key Personnel)
                        will be automatically added. Publish when ready.
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('tenders.admin') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Create Tender
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
