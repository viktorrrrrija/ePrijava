<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Department;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->user()->id;

        // Dohvata fakultete dodeljene ovom adminu
        $faculties = Faculty::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with('departments')
        ->get();

        return view('admin.dashboard', compact('faculties'));
    }

    public function applications(Request $request)
    {
        $userId = auth()->user()->id;

        // Dohvati fakultete ovog admina
        $faculties = Faculty::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();

        // Dohvati smerove samo za fakultete ovog admina
        $departments = Department::whereIn('faculty_id', $faculties->pluck('id'))->get();

        // Početna query za prijave
        $query = Application::with(['user', 'faculty', 'department', 'documents'])
            ->join('departments', 'applications.department_id', '=', 'departments.id')
            ->whereIn('applications.faculty_id', $faculties->pluck('id')); // preciziraj kolonu

        // Filter po fakultetu ako je izabran
        if ($request->filled('faculty_id') && $request->faculty_id != 'all') {
            $query->where('applications.faculty_id', $request->faculty_id);
            $departments = $departments->where('faculty_id', $request->faculty_id);
        }

        // Filter po smeru ako je izabran
        if ($request->filled('department_id') && $request->department_id != 'all') {
            $query->where('applications.department_id', $request->department_id);
        }

        // Filter po statusu ako je izabran
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('applications.status', $request->status);
        }

        // Sortiranje po smeru
        $query->orderBy('departments.name', 'asc')
            ->select('applications.*'); // važno da selektuje samo kolone iz applications

        $applications = $query->get();

        $statuses = Application::getStatuses();

        return view('admin.applications', compact('applications', 'faculties', 'departments', 'statuses'));
    }



    public function applicationsByFaculty(Faculty $faculty)
    {
        $applications = Application::where('faculty_id', $faculty->id)
            ->with(['user', 'department', 'documents'])
            ->get();

        return view('admin.applications', compact('faculty', 'applications'));
    }

    public function changeStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:in_process,incomplete,accepted,rejected'
        ]);

        $application->update([
            'status' => $request->status,
            'note' => $request->note
        ]);

        return back()->with('success', 'Status updated!');
    }

    public function reviewApplication(Application $application)
    {
        $statuses = Application::getStatuses();

        return view('admin.reviewapplication', compact('application', 'statuses'));
    }

    public function toggleFacultyActive(Faculty $faculty)
    {
        $faculty->active = !$faculty->active;
        $faculty->save();

        if (!$faculty->active) {
            $faculty->departments()->update(['active' => false]);
        }

        return back()->with('success', 'Faculty status updated!');
    }

    public function toggleDepartmentActive(Department $department)
    {
        $department->active = !$department->active;
        $department->save();

        return back()->with('success', 'Department status updated!');
    }

    public function showDocument(Application $application, $documentId)
    {
        // Pronađi dokument unutar prijave
        $document = $application->documents()->findOrFail($documentId);

        $filePath = 'private/' . $document->path;

        if (!Storage::disk('private')->exists($document->path)) {
            abort(404);
        }

        return response()->file(Storage::disk('private')->path($document->path));
    }

    public function exportApplications()
    {
        $applications = \App\Models\Application::with(['user', 'faculty', 'department'])->get();
        $statuses = \App\Models\Application::getStatuses(); 

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Naslovi kolona sa R.br.
        $sheet->setCellValue('A1', 'R.br.');
        $sheet->setCellValue('B1', 'ID');
        $sheet->setCellValue('C1', 'Kandidat');
        $sheet->setCellValue('D1', 'Fakultet');
        $sheet->setCellValue('E1', 'Smer');
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Napomena');

        // Popuni podatke
        $row = 2;
        $counter = 1; // redni broj
        foreach ($applications as $app) {
            $sheet->setCellValue('A'.$row, $counter); // R.br.
            $sheet->setCellValue('B'.$row, $app->user->id);
            $sheet->setCellValue('C'.$row, $app->user->first_name . ' ' . $app->user->last_name);
            $sheet->setCellValue('D'.$row, $app->faculty->name);
            $sheet->setCellValue('E'.$row, $app->department->name);
            $sheet->setCellValue('F'.$row, $statuses[$app->status] ?? $app->status);
            $sheet->setCellValue('G'.$row, $app->note ?? '-');
            $row++;
            $counter++;
        }

        $filename = 'prijave_' . date('Y-m-d_H-i-s') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }


}
