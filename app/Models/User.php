<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'iduser';
    public $timestamps = false;

    protected $fillable = [
        'login',
        'password',
        'token_au',
        'token_ax',
        'role_idrole',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'token_au' => 'boolean',
            'token_ax' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_idrole', 'idrole');
    }
}