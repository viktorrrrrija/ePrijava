<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dobrodošli, {{ auth()->user()->first_name }}!
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Uvodna kartica -->
            <div class="bg-white shadow rounded-lg p-6">
                <p class="text-gray-700">
                    Dobrodošli na platformu za elektronsku prijavu na konkurs Univerziteta u Kragujevcu. 
                    Ovde možete pregledati fakultete i smerove, podneti svoju prijavu i pratiti njen status.
                </p>
            </div>

            <!-- Aktivni konkursi -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">Aktivni konkursi</h3>
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="px-4 py-2 text-left">Naziv fakulteta</th>
                            <th class="px-4 py-2 text-left">Broj smerova</th>
                            <th class="px-4 py-2 text-left">Akcija</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($faculties as $faculty)
                            @if($faculty->active)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $faculty->name }}</td>
                                    <td class="px-4 py-2">{{ $faculty->departments->count() }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('faculties.departments', $faculty) }}" 
                                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                        Pogledaj smerove
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-center text-gray-500">Trenutno nema aktivnih konkursa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
