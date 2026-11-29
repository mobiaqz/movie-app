<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    protected $fillable = ['fullname', 'username', 'password', 'email', 'phone'];
    protected $hidden = ['password'];
    /**
     * پسورد خودکار hash می‌شه
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
