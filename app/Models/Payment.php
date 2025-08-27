<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_payment';
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        'id_student',
        'amount',
        'methode',
        'payment_date',
        'status'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_student');
    }
    public function transactionHistory()
    {
        return $this->hasMany(TransactionHistory::class, 'id_payment', 'id_payment');
    }
}