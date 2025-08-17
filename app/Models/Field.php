<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_field';
    public $timestamps = false;

    protected $fillable = [
        'id_student',
        'position',
        'skill'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_student');
    }
}
