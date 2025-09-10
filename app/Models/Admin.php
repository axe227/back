<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'admins'; // ou 'admin' selon ta table
    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token'];
}
