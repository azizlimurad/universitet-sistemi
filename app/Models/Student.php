<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['ad', 'soyad', 'sinif', 'email', 'telefon'];
    use HasFactory;
}
