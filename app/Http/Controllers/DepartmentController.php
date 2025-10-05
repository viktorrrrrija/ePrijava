<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function show(Department $department)
    {
        $facultyDocuments = $department->facultyDocuments()->with('documentType')->get();
        return view('departments.show', compact('department', 'facultyDocuments'));
    }
}
