<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nova prijava
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <!-- Forma za GET fakulteta i smera -->
                <form method="GET" action="{{ route('applications.create') }}">
                    <div class="mb-4">
                        <label for="faculty_id" class="block font-medium">Fakultet</label>
                        <select name="faculty_id" onchange="this.form.submit()" class="border rounded w-full p-2">
                            <option value="">Izaberite fakultet</option>
                            @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}"
                                    @if($selectedFacultyId == $faculty->id) selected @endif>
                                    {{ $faculty->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if($selectedFacultyId)
                        <div class="mb-4">
                            <label for="department_id" class="block font-medium">Smer</label>
                            <select name="department_id" onchange="this.form.submit()" class="border rounded w-full p-2">
                                <option value="">Izaberite smer</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        @if($selectedDepartmentId == $department->id) selected @endif>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </form>

                <!-- Forma za POST kreiranje prijave -->
                @if($selectedFacultyId)
                    @php
                        $disableSubmit = $facultyDocuments->isEmpty() || !$selectedDepartmentId;
                    @endphp
                    
                    <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="faculty_id" value="{{ $selectedFacultyId }}">
                        <input type="hidden" name="department_id" value="{{ $selectedDepartmentId }}">

                        @foreach($facultyDocuments as $doc)
                            <div class="mb-4">
                                <label class="block font-medium">{{ $doc->documentType->name }}</label>
                                <input type="file" name="documents[{{ $doc->document_type_id }}]" class="border rounded w-full p-2" required>
                            </div>
                        @endforeach

                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" {{ $disableSubmit ? 'disabled' : '' }}>
                            Kreiraj prijavu
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
