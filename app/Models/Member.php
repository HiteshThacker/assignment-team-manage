<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'parent_id'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function leader()
    {
        return $this->belongsTo(User::class, 'parent_id', 'id');
    }
}
