<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Moje prijave
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if($applications->isEmpty())
                    <p class="text-gray-500">Nemate nijednu prijavu.</p>
                @else
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-4 py-2 text-left">Fakultet</th>
                                <th class="px-4 py-2 text-left">Smer</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                <th class="px-4 py-2 text-left">Napomena</th>
                                <th class="px-4 py-2 text-left">Akcije</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $application->faculty->name }}</td>
                                    <td class="px-4 py-2">{{ $application->department->name }}</td>
                                    <td class="px-4 py-2">
                                        @php
                                            $statuses = \App\Models\Application::getStatuses();
                                            $statusLabel = $statuses[$application->status] ?? $application->status;
                                            $statusColor = match($application->status) {
                                                'pending' => 'bg-yellow-200 text-yellow-800',
                                                'in_process' => 'bg-blue-200 text-blue-800',
                                                'incomplete' => 'bg-gray-200 text-gray-800',
                                                'accepted' => 'bg-green-200 text-green-800',
                                                'rejected' => 'bg-red-200 text-red-800',
                                                default => 'bg-gray-100 text-gray-700',
                                            };
                                        @endphp
                                        <span class="px-2 py-1 rounded {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $application->note ?? '-' }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('applications.review', $application->id) }}" 
                                           class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-3 py-1 rounded-md">
                                            Pregled
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
