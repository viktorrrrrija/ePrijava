<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'document_type_id',
        'path',
        'type',
        'size',
    ];

    public function application() { return $this->belongsTo(Application::class); }
    public function documentType() { return $this->belongsTo(DocumentType::class, 'document_type_id'); }
}
