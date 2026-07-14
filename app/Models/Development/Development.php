<?php

namespace App\Models\Development;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Development\DevelopmentList;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Development extends Model
{
    use HasFactory, LangDb, Searchable;

    protected $fillable = ["title", "title_ar", "image", "status"];


    public function items()
    {
        return $this->hasMany(DevelopmentList::class, 'development_id', 'id');
    }


    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
