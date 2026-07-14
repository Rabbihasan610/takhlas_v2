<?php

namespace App\Models\Workshops;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Workshops\WorkshopList;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Workshop extends Model
{
    use HasFactory, LangDb, Searchable;

    protected $fillable = ["title", "title_ar", "image", "status"];


    public function items()
    {
        return $this->hasMany(WorkshopList::class, 'workshop_id', 'id');
    }


    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
