<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function uploadForm(Application $application)
    {
        $documentTypes = $application->department->facultyDocuments()
            ->with('documentType')
            ->get()
            ->pluck('documentType');

        return view('documents.upload', compact('application', 'documentTypes'));
    }

    public function upload(Request $request, Application $application)
    {
        $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads');

        ApplicationDocument::create([
            'application_id' => $application->id,
            'document_type_id' => $request->document_type_id,
            'path' => $path,
            'type' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
        ]);

        return back()->with('success', 'Document uploaded!');
    }
}
