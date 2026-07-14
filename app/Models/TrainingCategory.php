<?php

namespace App\Models;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCategory extends Model
{
    use HasFactory, LangDb;

    protected $guarded = ['id'];

    public function trainings()
    {
        return $this->hasMany(training::class, 'category_id', 'id');
    }
}
