<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Smerovi i potrebna dokumenta
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Tabela smerova -->
            <div class="bg-white shadow rounded-lg p-6">
                <p class="text-gray-500 text-sm mb-2">Kliknite na red sa smerom da vidite potrebna dokumenta</p>
                <h3 class="text-xl font-bold mb-4">Smerovi fakulteta: {{ $faculty->name }}</h3>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="px-4 py-2 text-left">Naziv smera</th>
                            <th class="px-4 py-2 text-left">Stepen</th>
                            <th class="px-4 py-2 text-left">Kapacitet</th>
                            <th class="px-4 py-2 text-left">Aktivan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faculty->departments as $department)
                            <tr class="border-b cursor-pointer hover:bg-gray-100" onclick="toggleAccordion('dept-{{ $department->id }}')">
                                <td class="px-4 py-2">{{ $department->name }}</td>
                                <td class="px-4 py-2">{{ $department->degree }}</td>
                                <td class="px-4 py-2">{{ $department->capacity }}</td>
                                <td class="px-4 py-2">
                                    @if($department->active)
                                        <span class="text-green-600 font-semibold">Da</span>
                                    @else
                                        <span class="text-red-600 font-semibold">Ne</span>
                                    @endif
                                </td>
                            </tr>
                            <!-- Accordion za dokumenta -->
                            <tr id="dept-{{ $department->id }}" class="hidden bg-gray-50">
                                <td colspan="4" class="px-6 py-3">
                                    @php
                                        // Kombinujemo dokumenta fakulteta i dokumenta specifična za smer
                                        $docs = $faculty->facultyDocument
                                            ->whereNull('department_id') // dokumenta fakulteta
                                            ->merge(
                                                $faculty->facultyDocument->where('department_id', $department->id) // dokumenta smera
                                            );
                                    @endphp

                                    @if($docs->count())
                                        <ul class="list-disc pl-5">
                                            @foreach($docs as $doc)
                                                @if($doc->documentType)
                                                    <li>
                                                        <strong>{{ $doc->documentType->name }}</strong>: 
                                                        {{ $doc->documentType->description }}
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-gray-500">Nema definisanih dokumenata za ovaj smer.</p>
                                    @endif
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
