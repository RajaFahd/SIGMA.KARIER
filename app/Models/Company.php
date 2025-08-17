<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_company';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_admin',
        'name',
        'industry',
        'desc',
        'address',
        'phone',
        'website',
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
    public function connection()
    {
        return $this->hasMany(Connection::class, 'id_company');
    }
    public function job_application()
    {
        return $this->hasMany(Job_application::class, 'id_company');
    }
    public function job_listing()
    {
        return $this->hasMany(Job_listing::class, 'id_company');
    }
}
