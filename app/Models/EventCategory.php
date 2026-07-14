<?php

namespace App\Models;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    use HasFactory, LangDb;

    public function events()
    {
        return $this->hasMany(Event::class, 'category_id', 'id');
    }
}
