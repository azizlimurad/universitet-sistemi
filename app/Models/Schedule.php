<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_id', 'fenn', 'sinif', 'gun', 'baslama_saati', 'bitis_saati', 'otaq'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
