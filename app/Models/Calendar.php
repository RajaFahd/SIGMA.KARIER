<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendar extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_calendar';
    public $timestamps = false;

    protected $fillable = [
        'id_mentorship',
        'date',
        'time',
        'topic'
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i'
    ];

    public function mentorship()
    {
        return $this->belongsTo(Mentorship::class, 'id_mentorship');
    }
}