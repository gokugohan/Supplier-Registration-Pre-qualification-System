<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evaluation: {{ $application->application_number }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="evaluationForm()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md">{{ session('error') }}</div>
            @endif

            <!-- Applicant Summary -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400">Supplier</p>
                        <p class="font-medium text-gray-800">{{ $application->supplier->company_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Tender</p>
                        <p class="font-medium text-gray-800">{{ $application->tender->reference_number ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Application</p>
                        <p class="font-medium text-gray-800">{{ $application->application_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Submitted</p>
                        <p class="font-medium text-gray-800">{{ $application->submitted_at?->format('d M Y') ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-gray-100 flex space-x-3">
                    <a href="{{ route('applications.show', $application) }}" class="text-sm text-blue-600 hover:underline">View Application</a>
                </div>
            </div>

            @if($myEvaluation?->status === 'submitted')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-sm text-green-800">
                    You have already submitted your evaluation for this application.
                    <strong>Score: {{ $myEvaluation->total_score }}/100 — {{ ucfirst($myEvaluation->pass_fail) }}</strong>
                </div>
            @endif

            <!-- Evaluation Form -->
            <form method="POST" action="{{ route('evaluations.store', $application) }}" class="space-y-6">
                @csrf

                <!-- Legal Compliance (Pass/Fail) -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Legal Compliance <span class="text-xs text-yellow-600 font-normal">(Pass/Fail — Mandatory)</span></h3>

                    <div class="flex items-center space-x-6 mb-3">
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="legal_compliance" value="1"
                                   {{ old('legal_compliance', $myEvaluation?->legal_compliance ? '1' : '') == '1' ? 'checked' : '' }}
                                   @input="calculateTotal()" class="text-green-600" required />
                            <span class="text-sm font-medium text-green-700">PASS — All legal documents are valid and compliant</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="legal_compliance" value="0"
                                   {{ old('legal_compliance', $myEvaluation?->legal_compliance === false ? '0' : '') == '0' ? 'checked' : '' }}
                                   @input="calculateTotal()" class="text-red-600" />
                            <span class="text-sm font-medium text-red-700">FAIL — Legal documents missing or invalid</span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('legal_compliance')" class="mt-2" />
                </div>

                <!-- Scored Criteria -->
                @php
                    $scoredCriteria = $application->tender->evaluationCriteria->where('criteria_type', 'scored');
                @endphp
                @foreach($scoredCriteria as $criterion)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-gray-900">{{ $criterion->name }}</h3>
                            <div class="text-right">
                                <span class="text-sm font-bold" :class="getScoreClass('{{ $criterion->id }}')" x-text="`${scores['{{ $criterion->id }}'] || 0} / {{ $criterion->max_score }}`"></span>
                                <span class="text-xs text-gray-400 ml-1">(min: {{ $criterion->min_pass_score }})</span>
                            </div>
                        </div>
                        @if($criterion->description)
                            <p class="text-xs text-gray-500 mb-3">{{ $criterion->description }}</p>
                        @endif
                        <div class="mb-2">
                            <input type="range"
                                   name="scores[{{ $criterion->id }}]"
                                   id="score_{{ $criterion->id }}"
                                   min="0" max="{{ $criterion->max_score }}" step="0.5"
                                   x-model="scores['{{ $criterion->id }}']"
                                   @input="calculateTotal()"
                                   value="{{ old('scores.'.$criterion->id, $myEvaluation?->criteria_scores[$criterion->id]['score'] ?? 0) }}"
                                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" />
                            <div class="flex justify-between text-xs text-gray-400 mt-0.5">
                                <span>0</span>
                                <span>{{ $criterion->min_pass_score }} (min)</span>
                                <span>{{ $criterion->max_score }}</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Evaluator Notes</label>
                            <textarea name="notes[{{ $criterion->id }}]" rows="2"
                                class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                placeholder="Justification for score...">{{ old('notes.'.$criterion->id, $myEvaluation?->criteria_scores[$criterion->id]['notes'] ?? '') }}</textarea>
                        </div>
                    </div>
                @endforeach

                <!-- Overall Notes -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-semibold text-gray-900 mb-3">General Notes (optional)</h3>
                    <textarea name="overall_notes" rows="4"
                        class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                        placeholder="Overall observations and recommendations...">{{ old('overall_notes', $myEvaluation?->overall_notes ?? '') }}</textarea>
                </div>

                <!-- Score Summary -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900">Total Score</h3>
                            <p class="text-xs text-gray-400">Minimum 60 points required to qualify</p>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold" :class="totalScore >= 60 ? 'text-green-600' : 'text-red-600'" x-text="`${totalScore} / 100`"></p>
                            <p class="text-sm font-medium" :class="totalScore >= 60 ? 'text-green-600' : 'text-red-600'"
                               x-text="totalScore >= 60 ? 'Likely PASS' : 'Likely FAIL'"></p>
                        </div>
                    </div>
                </div>

                @if(!$myEvaluation || $myEvaluation->status === 'draft')
                    <div class="flex items-center justify-between">
                        <a href="{{ route('applications.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                            Back to Applications
                        </a>
                        <div class="flex items-center space-x-3">
                            <button type="submit" class="px-4 py-2 bg-gray-600 text-white text-sm rounded-md hover:bg-gray-700">
                                Save Draft
                            </button>
                            <button type="button"
                                    onclick="document.getElementById('submit-form').submit()"
                                    class="px-6 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                                Submit Evaluation
                            </button>
                        </div>
                    </div>
                @endif
            </form>

            <!-- Separate submit form -->
            @if(!$myEvaluation || $myEvaluation->status === 'draft')
                <form id="submit-form" method="POST" action="{{ route('evaluations.submit', $application) }}" class="hidden">
                    @csrf
                </form>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function evaluationForm() {
            const maxScores = {
                @foreach($scoredCriteria as $criterion)
                '{{ $criterion->id }}': {{ $criterion->max_score }},
                @endforeach
            };
            const minScores = {
                @foreach($scoredCriteria as $criterion)
                '{{ $criterion->id }}': {{ $criterion->min_pass_score }},
                @endforeach
            };
            return {
                scores: {
                    @foreach($scoredCriteria as $criterion)
                    '{{ $criterion->id }}': {{ $myEvaluation?->criteria_scores[$criterion->id]['score'] ?? 0 }},
                    @endforeach
                },
                totalScore: 0,
                calculateTotal() {
                    this.totalScore = Object.values(this.scores).reduce((sum, v) => sum + parseFloat(v || 0), 0);
                },
                getScoreClass(id) {
                    const score = parseFloat(this.scores[id] || 0);
                    const min = minScores[id] || 0;
                    if (score >= min) return 'text-green-600';
                    if (score >= min * 0.8) return 'text-yellow-600';
                    return 'text-red-600';
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
