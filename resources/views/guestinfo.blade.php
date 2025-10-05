<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aktivne prijave | Univerzitet u Kragujevcu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">
    <div class="max-w-7xl mx-auto py-10 px-4">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Aktivni konkursi – Fakulteti i smerovi
            </h1>
            <a href="{{ url('/') }}" class="text-blue-600 hover:underline">← Nazad na početnu</a>
        </div>

        @forelse($faculties as $faculty)
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                    <a href="{{ $faculty->website }}" target="_blank" class="hover:underline">
                        {{ $faculty->name }}
                    </a>
                </h2>

                <p class="text-gray-500 mb-4">Kliknite na smer da vidite potrebna dokumenta:</p>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="px-4 py-2 text-left">Naziv smera</th>
                            <th class="px-4 py-2 text-left">Stepen</th>
                            <th class="px-4 py-2 text-left">Kapacitet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faculty->departments as $department)
                            <tr class="border-b cursor-pointer hover:bg-gray-100" onclick="toggleAccordion('dept-{{ $department->id }}')">
                                <td class="px-4 py-2">{{ $department->name }}</td>
                                <td class="px-4 py-2">{{ $department->degree }}</td>
                                <td class="px-4 py-2">{{ $department->capacity }}</td>
                            </tr>

                            <tr id="dept-{{ $department->id }}" class="hidden bg-gray-50">
                                <td colspan="3" class="px-6 py-3">
                                    @php
                                        $docs = $faculty->facultyDocument
                                            ->whereNull('department_id')
                                            ->merge(
                                                $faculty->facultyDocument->where('department_id', $department->id)
                                            );
                                    @endphp

                                    @if($docs->count())
                                        <ul class="list-disc pl-5">
                                            @foreach($docs as $doc)
                                                @if($doc->documentType)
                                                    <li>
                                                        <strong>{{ $doc->documentType->name }}</strong> –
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
        @empty
            <p class="text-center text-gray-600">Trenutno nema aktivnih fakulteta.</p>
        @endforelse
    </div>

    <script>
        function toggleAccordion(id) {
            document.getElementById(id)?.classList.toggle('hidden');
        }
    </script>
</body>
<footer class="bg-white shadow text-center py-4">
    ePrijava &copy; | Copyright 2025
</footer>
</html>
