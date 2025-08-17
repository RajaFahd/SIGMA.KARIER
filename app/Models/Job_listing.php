<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job_listing extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_job';
    public $timestamps = false;

    protected $fillable = [
        'id_company',
        'id_admin',
        'title',
        'desc',
        'requirement',
        'location',
        'type_work',
        'type_paid',
        'quota',
        'status',
        'created_at',
        'deadline'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'deadline' => 'datetime'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'id_company');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
    public function job_application()
    {
        return $this->hasMany(Job_application::class, 'id_job');
    }
}
