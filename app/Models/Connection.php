<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_connection';
    public $timestamps = false;

    protected $fillable = [
        'id_company',
        'id_student',
        'status',
        'requested_by',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'id_company');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_student');
    }
}