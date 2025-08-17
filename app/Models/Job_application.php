<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job_application extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_application';
    public $timestamps = false;

    protected $fillable = [
        'id_student',
        'id_company',
        'id_job',
        'status',
        'applied_at'
    ];

    protected $casts = [
        'applied_at' => 'datetime'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_student');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'id_company');
    }

    public function job_listing()
    {
        return $this->belongsTo(Job_listing::class, 'id_job');
    }
}
