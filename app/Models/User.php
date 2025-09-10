<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password','remember_token'];

    protected $hidden = ['password'];

    public function companies() {
        return $this->hasMany(Company::class);
    }

    public function activeCompany() {
        return $this->belongsToMany(Company::class, 'user_active_companies')
                    ->withTimestamps()
                    ->latest('user_active_companies.created_at')
                    ->limit(1);
    }
}
