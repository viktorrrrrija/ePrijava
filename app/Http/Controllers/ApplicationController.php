<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\ApplicationDocument;
use App\Models\FacultyDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Auth::user()->applications()->with(['faculty', 'department'])->get();
        
        return view('applications.index', compact('applications'));
    }

    public function create(Request $request)
    {
        $faculties = Faculty::with('departments')->where('active', true)->get();
        $departments = collect();
        $facultyDocuments = collect();

        $selectedFacultyId = $request->faculty_id;
        $selectedDepartmentId = $request->department_id;

        if ($selectedFacultyId) {
            $faculty = $faculties->find($selectedFacultyId);
            if ($faculty) {
                $departments = $faculty->departments->where('active', true);
            }
        }

        if ($selectedFacultyId && $selectedDepartmentId) {
            $facultyDocuments = FacultyDocument::where('faculty_id', $selectedFacultyId)
                ->where(function($query) use ($selectedDepartmentId) {
                    // dokumenti koji su za ceo fakultet ili za izabrani smer
                    $query->whereNull('department_id');
                    if ($selectedDepartmentId) {
                        $query->orWhere('department_id', $selectedDepartmentId);
                    }
                })
                ->with('documentType')
                ->get();

        }

        return view('applications.create', compact(
            'faculties', 'departments',
            'selectedFacultyId', 'selectedDepartmentId',
            'facultyDocuments'
        ));
    }



    public function store(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'department_id' => 'required|exists:departments,id',
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $application = Application::create([
            'user_id' => Auth::id(),
            'faculty_id' => $request->faculty_id,
            'department_id' => $request->department_id,
            'status' => 'pending',
            'note' => $request->note,
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $documentTypeId => $file) {
                $path = $file->store('uploads');

                ApplicationDocument::create([
                    'application_id' => $application->id,
                    'document_type_id' => $documentTypeId,
                    'path' => $path,
                    'type' => $file->getClientOriginalExtension(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('applications.index')->with('success', 'Application submitted!');
    }

    public function show(Application $application)
    {
        
        return view('applications.show', compact('application'));
    }


    public function review($id)
    {
        $application = Application::with(['faculty', 'department', 'documents.documentType'])->findOrFail($id);

        // Proveri da li prijava pripada ulogovanom korisniku
        if ($application->user_id !== auth()->id()) {
            abort(403, 'Nemate pravo da pregledate ovu prijavu.');
        }

        return view('applications.review', compact('application'));
    }


    public function updateDocuments(Request $request, $id)
    {
        $application = Application::with('documents')->findOrFail($id);

        // Proveri da li prijava pripada ulogovanom korisniku
        if ($application->user_id !== auth()->id()) {
            abort(403, 'Nemate pravo da menjate ovu prijavu.');
        }

        // Zabrani izmenu ako je status konačan
        if (in_array($application->status, [Application::STATUS_ACCEPTED, Application::STATUS_REJECTED])) {
            return redirect()->route('applications.review', $application->id)
                ->with('error', 'Nije dozvoljena izmena dokumenata za ovu prijavu.');
        }

        // Izmena fajlova dokumenata
        foreach ($application->documents as $document) {
            if ($request->hasFile("documents.{$document->id}")) {
                $file = $request->file("documents.{$document->id}");
                $path = $file->store('uploads');

                $document->path = $path;
                $document->type = $file->getClientOriginalExtension();
                $document->size = $file->getSize();
                $document->save();
            }
        }

        return redirect()->route('applications.review', $application->id)
            ->with('success', 'Dokumenti su uspešno izmenjeni.');
    }

    public function showDocument(Application $application, $documentId)
    {
        $document = $application->documents()->findOrFail($documentId);

        // Ovaj check nije potreban za admina, možeš ga ukloniti ili zameniti
        // if (auth()->id() !== $application->user_id) { abort(403); }

        $filePath = 'private/' . $document->path;

        if (!Storage::disk('private')->exists($document->path)) {
            abort(404);
        }

        return response()->file(Storage::disk('private')->path($document->path));

    }


}
