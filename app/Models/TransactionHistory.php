<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionHistory extends Model
{
    protected $primaryKey = 'id_history';

    protected $fillable = [
        'id_student',
        'id_payment',
        'name_item',
        'total_payment',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_student', 'id_student');
    }
}
