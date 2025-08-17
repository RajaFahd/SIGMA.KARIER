<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentorship extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_mentorship';
    public $timestamps = false;

    protected $fillable = [
        'topic',
        'date',
        'start_time',
        'end_time',
        'price',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i'
    ];

    public function mentor(): BelongsToMany
    {
        return $this->belongsToMany(Mentor::class, 'mentorship_mentor', 'id_mentorship', 'id_mentor');
    }

    public function student(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'mentorship_student', 'id_mentorship', 'id_student')
                    ->withPivot('id_payment')
                    ->withTimestamps();
    }
    public function cart()
    {
        return $this->morphMany(Cart::class, 'item');
    }
}