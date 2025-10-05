<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacultyDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_id',
        'department_id',	
        'document_type_id',
    ];

    public function faculty() { return $this->belongsTo(Faculty::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function documentType() { return $this->belongsTo(DocumentType::class); }
}
