<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Honor extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_honor';
    public $timestamps = false;

    protected $fillable = [
        'id_mentor',
        'title',
        'desc',
        'date_awarded'
    ];

    protected $casts = [
        'date_awarded' => 'date'
    ];

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'id_mentor');
    }
}