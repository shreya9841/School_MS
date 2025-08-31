<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    //use HasFactory;
    protected $table = 'userinfo'; // Explicitly set the table name
    protected $fillable = ['name', 'email', 'password'];
}
