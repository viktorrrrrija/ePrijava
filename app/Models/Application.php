<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',	
        'faculty_id',	
        'department_id',	
        'status',
        'note',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_IN_PROCESS = 'in_process';
    const STATUS_INCOMPLETE = 'incomplete';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';

    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Na čekanju',
            self::STATUS_IN_PROCESS => 'U obradi',
            self::STATUS_INCOMPLETE => 'Nepotpuna',
            self::STATUS_ACCEPTED => 'Prihvaćena',
            self::STATUS_REJECTED => 'Odbijena',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function faculty() { return $this->belongsTo(Faculty::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function documents() { return $this->hasMany(ApplicationDocument::class); }

      
    public function getStatusLabelAttribute()
    {
        return self::getStatuses()[$this->status] ?? 'Nepoznato';
    }

    public function canBeModified()
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_IN_PROCESS,
            self::STATUS_INCOMPLETE
        ]);
    }

}
