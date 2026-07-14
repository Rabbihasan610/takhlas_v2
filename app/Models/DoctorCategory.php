<?php

namespace App\Models;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorCategory extends Model
{
    use HasFactory, LangDb;

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'category_id', 'id');
    }
}
