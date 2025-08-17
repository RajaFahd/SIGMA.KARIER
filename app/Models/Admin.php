<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_admin';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'full_name'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function company()
    {
        return $this->hasMany(Company::class, 'id_admin');
    }
    public function mentor()
    {
        return $this->hasMany(Mentor::class, 'id_admin');
    }
    public function job_listing()
    {
        return $this->hasMany(Job_listing::class, 'id_admin');
    }
}
