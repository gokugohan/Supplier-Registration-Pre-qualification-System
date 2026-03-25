<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Audit Log
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Timestamp</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Changes</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($logs as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">
                                    <p class="text-sm text-gray-700">{{ $log->created_at->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-400">{{ $log->created_at->format('H:i:s') }}</p>
                                </td>
                                <td class="px-6 py-3">
                                    <p class="text-sm font-medium text-gray-800">{{ $log->user->name ?? 'System' }}</p>
                                    <p class="text-xs text-gray-400 capitalize">{{ $log->user->role ?? '' }}</p>
                                </td>
                                <td class="px-6 py-3">
                                    <span class="text-xs font-mono bg-gray-100 text-gray-700 px-2 py-0.5 rounded">{{ $log->action }}</span>
                                </td>
                                <td class="px-6 py-3 text-xs text-gray-600">
                                    @if($log->model_type)
                                        <span class="text-gray-500">{{ class_basename($log->model_type) }}</span>
                                        @if($log->model_id)
                                            <span class="text-gray-400"> #{{ $log->model_id }}</span>
                                        @endif
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    @if($log->description)
                                        <p class="text-xs text-gray-600">{{ $log->description }}</p>
                                    @endif
                                    @if(!empty($log->new_values))
                                        <div class="text-xs text-gray-400 mt-0.5 font-mono">
                                            @foreach(array_slice($log->new_values, 0, 2) as $key => $value)
                                                <span class="block">{{ $key }}: {{ is_array($value) ? '[...]' : Str::limit((string)$value, 30) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-xs text-gray-500 font-mono">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">No audit log entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
