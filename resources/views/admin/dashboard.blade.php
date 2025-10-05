<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dobrodošli, {{ auth()->user()->first_name }}! 
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Kartice sa brzim pregledom -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-4 shadow rounded-lg">
                    <h3 class="text-lg font-semibold">Ukupno fakulteta</h3>
                    <p class="text-2xl font-bold">{{ $faculties->count() }}</p>
                </div>
                <div class="bg-white p-4 shadow rounded-lg">
                    <h3 class="text-lg font-semibold">Ukupno smerova</h3>
                    <p class="text-2xl font-bold">
                        {{ $faculties->pluck('departments')->flatten()->count() }}
                    </p>
                </div>
                <div class="bg-white p-4 shadow rounded-lg">
                    <h3 class="text-lg font-semibold">Ukupno prijava</h3>
                    <p class="text-2xl font-bold">{{ $faculties->pluck('applications')->flatten()->count() }}</p>
                </div>
            </div>

            <!-- Tabela fakulteta -->
            <div class="bg-white shadow rounded-lg p-4">
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="px-4 py-2 text-left">Naziv fakulteta</th>
                            <th class="px-4 py-2 text-left">Aktivan</th>
                            <th class="px-4 py-2 text-left">Broj smerova</th>
                            <th class="px-4 py-2 text-left">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($faculties as $faculty)
                            <tr class="border-b cursor-pointer hover:bg-gray-100" onclick="toggleAccordion('faculty-{{ $faculty->id }}')">
                                <td class="px-4 py-2">{{ $faculty->name }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 rounded text-white {{ $faculty->active ? 'bg-green-500' : 'bg-red-500' }}">
                                        {{ $faculty->active ? 'Da' : 'Ne' }}
                                    </span>
                                </td>
                                <td class="px-4 py-2">{{ $faculty->departments->count() }}</td>
                                <td class="px-4 py-2 flex gap-2">
                                    <form action="{{ route('admin.faculty.toggle', $faculty) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600">
                                            {{ $faculty->active ? 'Deaktiviraj' : 'Aktiviraj' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Accordion: Smerovi fakulteta -->
                            <tr id="faculty-{{ $faculty->id }}" class="hidden bg-gray-50">
                                <td colspan="4" class="px-6 py-3">
                                    <table class="min-w-full">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="px-4 py-2 text-left">Naziv smera</th>
                                                <th class="px-4 py-2 text-left">Stepen</th>
                                                <th class="px-4 py-2 text-left">Kapacitet</th>
                                                <th class="px-4 py-2 text-left">Aktivan</th>
                                                <th class="px-4 py-2 text-left">Akcije</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($faculty->departments as $department)
                                                <tr class="border-b">
                                                    <td class="px-4 py-2">{{ $department->name }}</td>
                                                    <td class="px-4 py-2">{{ $department->degree }}</td>
                                                    <td class="px-4 py-2">{{ $department->capacity }}</td>
                                                    <td class="px-4 py-2">
                                                        <span class="px-2 py-1 rounded text-white {{ ($department->active && $faculty->active) ? 'bg-green-500' : 'bg-red-500' }}">
                                                            {{ ($department->active && $faculty->active) ? 'Da' : 'Ne' }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-2">
                                                        <form action="{{ route('admin.department.toggle', $department) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" 
                                                                    class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600"
                                                                    {{ !$faculty->active ? 'disabled' : '' }}>
                                                                {{ $department->active ? 'Deaktiviraj' : 'Aktiviraj' }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

     <script>
        function toggleAccordion(id) {
            const row = document.getElementById(id);
            row.classList.toggle('hidden');
        }
    </script>

</x-app-layout>
