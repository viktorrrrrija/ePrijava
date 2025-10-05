<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'website',
        'code',
        'active'
    ];

    public function departments() { return $this-> hasMany(Department::class); }
    public function facultyDocument() { return $this-> hasMany(FacultyDocument::class); }
    public function admins() { return $this-> hasMany(FacultyAdmin::class); }
    public function applications() { return $this-> hasMany(Application::class); }

}
