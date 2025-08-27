<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class ClassModel extends Model
{
    protected $table = 'class_models';
    protected $primaryKey = 'id_class';
    protected $fillable = [
        'title', 
        'description', 
        'price',
        'img'
    ];
    protected static function booted()
    {
        static::deleting(function ($class) {
            // Hapus semua cart yang terkait dengan class ini
            $class->cart()->delete();
        });
    }
    public function mentor(): BelongsToMany
    {
        return $this->belongsToMany(Mentor::class, 'class_mentor', 'id_class', 'id_mentor');
    }

    public function student(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'class_student', 'id_class', 'id_student')
                    ->withPivot('id_history')
                    ->withTimestamps();
    }
    public function cart()
    {
        return $this->morphMany(Cart::class, 'item');
    }
}
