<?php

namespace App\Models;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationCategory extends Model
{
    use HasFactory, Searchable, LangDb;

    protected $guarded = ['id'];

    public function educations()
    {
        return $this->hasMany(Education::class, 'category_id', 'id');
    }
}
