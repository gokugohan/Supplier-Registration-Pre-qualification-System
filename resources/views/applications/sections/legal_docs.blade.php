<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section B: Legal Documents &mdash; {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md">{{ session('error') }}</div>
            @endif

            @include('applications.sections._progress', ['progress' => $progress, 'current' => 'legal_docs'])

            <div class="bg-blue-50 border border-blue-200 rounded-md p-4 text-sm text-blue-700">
                Upload all required legal documents. Files must be PDF, JPG, or PNG format, max 5MB each.
                Required documents are marked with <span class="text-red-500 font-bold">*</span>.
            </div>

            <!-- Document Upload Cards -->
            @foreach($documents as $doc)
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <h4 class="font-medium text-gray-900 text-sm">
                                {{ $doc['label'] }}
                                @if($doc['required'])<span class="text-red-500 ml-1">*</span>@endif
                            </h4>
                            @if($doc['uploaded'] && $doc['document'])
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Uploaded: {{ $doc['document']->file_name }}
                                    ({{ number_format($doc['document']->file_size / 1024, 1) }} KB)
                                </p>
                            @endif
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($doc['uploaded'])
                                @php
                                    $vc = match($doc['verification']) {
                                        'verified' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                        default => 'bg-yellow-100 text-yellow-700',
                                    };
                                @endphp
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $vc }}">{{ ucfirst($doc['verification'] ?? 'pending') }}</span>
                                <a href="{{ route('documents.download', $doc['document']) }}" class="text-xs text-blue-600 hover:underline">Download</a>
                            @else
                                <span class="text-xs text-gray-400">Not uploaded</span>
                            @endif
                        </div>
                    </div>

                    @if($doc['verification'] === 'rejected' && $doc['document']?->rejection_reason)
                        <div class="mb-3 p-2 bg-red-50 border border-red-200 rounded text-xs text-red-700">
                            Rejection reason: {{ $doc['document']->rejection_reason }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('documents.store', $application) }}" enctype="multipart/form-data" class="flex items-center space-x-3">
                        @csrf
                        <input type="hidden" name="section_type" value="legal_docs">
                        <input type="hidden" name="document_type" value="{{ $doc['type'] }}">
                        <input type="hidden" name="document_label" value="{{ $doc['label'] }}">
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"
                               class="block text-sm text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 flex-shrink-0">
                            {{ $doc['uploaded'] ? 'Replace' : 'Upload' }}
                        </button>
                    </form>
                </div>
            @endforeach

            <!-- Complete Section -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                @php
                    $requiredUploaded = collect($documents)->where('required', true)->every(fn($d) => $d['uploaded']);
                @endphp
                @if(!$requiredUploaded)
                    <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-md text-sm text-yellow-700 mb-4">
                        Upload all required documents (*) before completing this section.
                    </div>
                @endif
                <form method="POST" action="{{ route('applications.sections.update', [$application, 'legal_docs']) }}">
                    @csrf
                    @method('PUT')
                    <div class="flex items-center justify-between">
                        <a href="{{ route('applications.sections.show', [$application, 'applicant_info']) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            &larr; Section A
                        </a>
                        <button type="submit" {{ !$requiredUploaded ? 'disabled' : '' }}
                                class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Mark Complete &amp; Continue to Section C
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
