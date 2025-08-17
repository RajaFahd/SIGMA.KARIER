<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $primaryKey = 'id_cart';
    protected $fillable = [
        'id_student', 
        'item_id', 
        'item_type', 
        'quantity', 
        'price'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class,  'id_student', 'id_student');
    }

    public function item()
    {
        return $this->morphTo();
    }
}
