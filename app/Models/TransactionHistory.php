<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionHistory extends Model
{
    protected $primaryKey = 'id_history';

    protected $fillable = [
        'id_student',
        'name_item',
        'total_payment',
        'methode',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_student', 'id_student');
    }
    public function payment()
    {
        return $this->belongsTo(Payment::class, 'id_payment', 'id_payment');
    }
    public function mentorshipStudents()
    {
        return $this->hasMany(MentorshipStudent::class, 'id_history', 'id_history');
    }
}
