<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Tenders
            </h2>
            <a href="{{ route('tenders.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                + New Tender
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tender</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applications</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($tenders as $tender)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900">{{ Str::limit($tender->title, 60) }}</p>
                                    <p class="text-xs text-gray-500">{{ $tender->reference_number }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs capitalize text-gray-700">{{ $tender->category }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass = match($tender->status) {
                                            'published' => 'bg-green-100 text-green-700',
                                            'draft' => 'bg-gray-100 text-gray-600',
                                            'closed' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-600'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($tender->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-700">{{ $tender->prequalification_deadline->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-400">{{ $tender->prequalification_deadline->diffForHumans() }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-700">{{ $tender->applications->count() }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('tenders.show', $tender) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                        @if($tender->status === 'draft')
                                            <a href="{{ route('tenders.edit', $tender) }}" class="text-xs text-gray-600 hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('tenders.publish', $tender) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs text-green-600 hover:underline">Publish</button>
                                            </form>
                                            <form method="POST" action="{{ route('tenders.destroy', $tender) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500 hover:underline"
                                                        onclick="return confirm('Delete this tender?')">Delete</button>
                                            </form>
                                        @elseif($tender->status === 'published')
                                            <form method="POST" action="{{ route('tenders.close', $tender) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs text-red-500 hover:underline"
                                                        onclick="return confirm('Close this tender?')">Close</button>
                                            </form>
                                        @endif
                                        @if($tender->applications->count() > 0)
                                            <a href="{{ route('reports.tender', $tender) }}" class="text-xs text-purple-600 hover:underline">Report</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">No tenders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $tenders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
