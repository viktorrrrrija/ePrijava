<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Prijave na fakultetima
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Forma za filtriranje po fakultetu -->
                <form method="GET" action="{{ route('admin.applications') }}" class="mb-4 flex gap-2 items-center">
                    <label for="faculty_id" class="font-medium text-gray-700">Prikaži prijave za:</label>
                    <select name="faculty_id" id="faculty_id" class="border-gray-300 rounded px-3 py-1">
                        <option value="">Svi fakulteti</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}" {{ request('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>

                    <label for="department_id" class="font-medium text-gray-700">Smer:</label>
                    <select name="department_id" id="department_id" class="border-gray-300 rounded px-3 py-1">
                        <option value="">Svi smerovi</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    <label for="status" class="font-medium text-gray-700">Status prijave:</label>
                    <select name="status" id="status" class="border-gray-300 rounded px-3 py-1 w-60">
                        <option value="all">Svi statusi</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">Filtriraj</button>
                </form>

                @if($applications->isEmpty())
                    <p class="text-gray-500">Trenutno nema prijava za fakultete koje pratite.</p>
                @else
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-4 py-2 text-left">ID</th>
                                <th class="px-4 py-2 text-left">Kandidat</th>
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
                                    <td class="px-4 py-2">{{ $application->user->id }}</td>
                                    <td class="px-4 py-2">{{ $application->user->first_name }} {{ $application->user->last_name }}</td>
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
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('admin.application.review', $application) }}" 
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
            <div class="mt-4 mb-4">
                <a href="{{ route('admin.applications.export', request()->query()) }}" 
                class="flex items-center gap-1 text-[#6c824a] underline">
                    Preuzmi
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" 
                        class="bi bi-download" viewBox="0 0 16 16">
                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"/>
                    <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"/>
                    </svg>
                    
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
