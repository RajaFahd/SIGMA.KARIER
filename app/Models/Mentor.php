<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_mentor';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_admin',
        'full_name',
        'expertise',
        'bio',
        'phone',
        'no_certificate',
        'status',
        'img'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
    public function mentorship(): BelongsToMany
    {
        return $this->belongsToMany(Mentorship::class, 'mentorship_mentor', 'id_mentor', 'id_mentorship');
    }

    public function class(): BelongsToMany
    {
        return $this->belongsToMany(ClassModel::class, 'class_mentor', 'id_mentor', 'id_class');
    }
    public function honor()
    {
        return $this->hasMany(Honor::class, 'id_mentor');
    }
}
