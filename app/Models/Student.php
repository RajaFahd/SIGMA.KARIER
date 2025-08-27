<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_student';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'full_name',
        'desc',
        'university',
        'major',
        'phone',
        'address',
        'sosmed',
        'experience',
        'cv',
        'portfolio',
        'birth_date',
        'gender',
        'img',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'membership' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function field()
    {
        return $this->hasMany(Field::class, 'id_student');
    }
    public function job_application()
    {
        return $this->hasMany(Job_application::class, 'id_student');
    }
    public function connection()
    {
        return $this->hasMany(Connection::class, 'id_student');
    }
    public function payment()
    {
        return $this->hasMany(Payment::class, 'id_student');
    }
    public function transaction_history()
    {
        return $this->hasMany(TransactionHistory::class, 'id_student', 'id_student');
    }
    public function mentorship(): BelongsToMany
    {
        return $this->belongsToMany(Mentorship::class, 'mentorship_student', 'id_student', 'id_mentorship')
                    ->withPivot('id_history')
                    ->withTimestamps();
    }

    public function class(): BelongsToMany
    {
        return $this->belongsToMany(ClassModel::class, 'class_student', 'id_student', 'id_class')
                    ->withPivot('id_history')
                    ->withTimestamps();
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'id_student');
    }
}
