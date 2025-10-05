<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'required',
        'size',
        'formats',
        'description',
    ];

    public function facultyDocuments() { return $this->hasMany(FacultyDocument::class); }
    public function applicationDocuments() { return $this->hasMany(ApplicationDocument::class); }
}
