<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pregled prijave kandidata #{{ $application->user->id }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-4">Detalji prijave</h3>
                <p><strong>Kandidat:</strong> {{ $application->user->first_name }} {{ $application->user->last_name }}</p>
                <p><strong>Fakultet:</strong> {{ $application->faculty->name }}</p>
                <p><strong>Smer:</strong> {{ $application->department->name }}</p>
                <p><strong>Trenutni status:</strong> {{ $application->status_label }}</p>
                <p><strong>Napomena:</strong> {{ $application->note ?? '-' }}</p>

                <hr class="my-4">

                <h3 class="text-lg font-semibold mb-2">Dokumenti</h3>
                @foreach($application->documents as $doc)
                    <div class="mb-4">
                        <p>{{ $doc->documentType->name ?? 'Dokument' }}</p>
                        <iframe 
                            src="{{ route('admin.application.document', ['application' => $application->id, 'document' => $doc->id]) }}"
                            class="w-full h-[800px]  border" 
                            frameborder="0">
                        </iframe>
                    </div>
                @endforeach


                <hr class="my-4">

                <h3 class="text-lg font-semibold mb-2">Ažuriraj prijavu</h3>
                <form action="{{ route('admin.application.changeStatus', $application) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label for="status" class="block font-medium text-gray-700">Status prijave</label>
                        <select name="status" id="status" class="border-gray-300 rounded px-3 py-1 w-64">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $application->status == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="note" class="block font-medium text-gray-700">Napomena (opciono)</label>
                        <textarea name="note" id="note" class="border-gray-300 rounded w-full px-3 py-2" rows="4">{{ $application->note }}</textarea>
                    </div>

                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        Sačuvaj promene
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
