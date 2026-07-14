<?php

namespace App\Models\Development;

use App\Traits\LangDb;
use App\Traits\Searchable;
use App\Models\Development\Development;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DevelopmentCategory extends Model
{
    use HasFactory, LangDb, Searchable;

    protected $guarded = ['id'];

    public function developments()
    {
        return $this->hasMany(Development::class, 'development_category_id', 'id');
    }
}
