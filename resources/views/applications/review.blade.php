<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pregled prijave
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-md rounded-lg p-6">

            {{-- Prikaz informacija o prijavi --}}
            <h3 class="text-lg font-semibold mb-4">Informacije o prijavi</h3>
            <div class="space-y-2">
                <p><strong>Fakultet:</strong> {{ $application->faculty->name }}</p>
                <p><strong>Smer:</strong> {{ $application->department->name }}</p>
                <p><strong>Status prijave:</strong> 
                    @php
                        $status = $application->status;
                        $statusLabel = $application->status_label; // koristi accessor
                        $statusColor = match($status) {
                            \App\Models\Application::STATUS_PENDING => 'bg-yellow-200 text-yellow-800',
                            \App\Models\Application::STATUS_IN_PROCESS => 'bg-blue-200 text-blue-800',
                            \App\Models\Application::STATUS_INCOMPLETE => 'bg-gray-200 text-gray-800',
                            \App\Models\Application::STATUS_ACCEPTED => 'bg-green-200 text-green-800',
                            \App\Models\Application::STATUS_REJECTED => 'bg-red-200 text-red-800',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded {{ $statusColor }}">
                        {{ $statusLabel }}
                    </span>
                </p>
                <p><strong>Poruka:</strong> {{ $application->note ?? 'Nema poruke' }}</p>
            </div>

            {{-- Forma za izmenu dokumenata (samo ako status NIJE prihvaćen ili odbijen) --}}
            @if($application->canBeModified())
                <h3 class="text-lg font-semibold mt-8 mb-4">Izmena dokumenata</h3>
                <form method="POST" action="{{ route('applications.updateDocuments', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        @foreach($application->documents as $document) 
                            <div class="border p-3 rounded mb-4">
                                <p><strong>{{ $document->documentType->name ?? 'Dokument' }}</strong></p>
                                
                                {{-- Prikaz fajla --}}
                                @if(strtolower(pathinfo($document->path, PATHINFO_EXTENSION)) === 'pdf')
                                    <iframe 
                                        src="{{ route('applications.documents.show', ['application' => $application->id, 'documentId' => $document->id]) }}" 
                                        class="w-full h-[90vh] border rounded mt-2"
                                        frameborder="0">
                                    </iframe>
                                @else
                                    <a href="{{ route('applications.documents.show', $document->id) }}" 
                                    target="_blank" class="text-blue-600 underline mt-2 inline-block">
                                    Preuzmi fajl
                                    </a>
                                @endif


                                {{-- Upload novog fajla --}}
                                <input type="file" name="documents[{{ $document->id }}]" class="mt-2 border rounded p-2 w-full">
                            </div>
                        @endforeach


                        @if($application->documents->isEmpty())
                            <p class="text-gray-500">Nema dokumenata za ovu prijavu.</p>
                        @endif
                    </div>

                    <div class="mt-6">
                        <x-primary-button>
                            Sačuvaj izmene
                        </x-primary-button>
                    </div>
                </form>
            @else
                <div class="mt-6 p-4 bg-gray-100 border rounded text-gray-700">
                    <strong>Napomena:</strong> Pošto je status prijave 
                    <em>{{ $application->status_label }}</em>, dokumenta se više ne mogu menjati.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
