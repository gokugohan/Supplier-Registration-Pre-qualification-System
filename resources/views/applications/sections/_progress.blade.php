@php
    $sections = [
        'applicant_info'     => 'A',
        'legal_docs'         => 'B',
        'financial_capacity' => 'C',
        'technical_capacity' => 'D',
        'past_experience'    => 'E',
        'key_personnel'      => 'F',
        'declarations'       => 'G',
    ];
@endphp
<div class="bg-white rounded-lg shadow-sm p-4">
    <div class="flex items-center justify-between">
        @foreach($sections as $key => $letter)
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                    {{ $current === $key ? 'bg-blue-600 text-white ring-2 ring-blue-300' :
                       ($progress[$key] ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-500') }}">
                    @if($progress[$key] && $current !== $key)
                        ✓
                    @else
                        {{ $letter }}
                    @endif
                </div>
                <span class="text-xs mt-1 {{ $current === $key ? 'text-blue-700 font-medium' : 'text-gray-400' }}">{{ $letter }}</span>
            </div>
            @if(!$loop->last)
                <div class="flex-1 h-0.5 {{ $progress[$key] ? 'bg-green-400' : 'bg-gray-200' }} mx-1"></div>
            @endif
        @endforeach
    </div>
</div>
