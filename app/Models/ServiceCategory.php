<?php

namespace App\Models;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory, LangDb, Searchable;

    protected $guarded = ['id'];

    public function services()
    {
        return $this->hasMany(Service::class, 'service_category_id', 'id');
    }
}
