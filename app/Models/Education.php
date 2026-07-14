<?php

namespace App\Models;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Education extends Model
{
    use HasFactory, LangDb, Searchable;

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(EducationCategory::class, 'category_id', 'id');
    }
}
