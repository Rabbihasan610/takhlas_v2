<?php

namespace App\Models;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class training extends Model
{
    use HasFactory, Searchable, LangDb;
    protected $guarded = ['id'];



    public function category()
    {
        return $this->belongsTo(TrainingCategory::class, 'category_id', 'id');
    }
}
