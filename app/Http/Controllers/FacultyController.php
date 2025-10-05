<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::where('active', true)->get();
        return view('faculties.index', compact('faculties'));
    }

    public function show(Faculty $faculty)
    {
        $departments = $faculty->departments()->where('active', true)->get();
        return view('faculties.show', compact('faculty', 'departments'));
    }

    public function showDepartments(Faculty $faculty)
    {
        // Učitaj departmane i dokumenta fakulteta
        $faculty->load(['departments', 'facultyDocument']); // assumes Faculty model has relations

        return view('faculties.departments', compact('faculty'));
    }

    public function guestInfo()
    {
        $faculties = \App\Models\Faculty::with(['departments' => function($query) {
                $query->where('active', true);
            }, 'facultyDocument.documentType'])
            ->where('active', true)
            ->get();

        return view('guestinfo', compact('faculties'));
    }


}


