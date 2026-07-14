<?php

namespace App\Models;

use App\Traits\LangDb;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory, LangDb, Searchable;

    protected $guarded = ['id'];

    public function servicecategory(){
        return $this->belongsTo(ServiceCategory::class, 'service_category_id', 'id');
    }
}
