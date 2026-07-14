<?php

namespace App\Models\Development;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DevelopmentList extends Model
{
    use HasFactory, LangDb;

    protected $table = 'development_lists';

    protected $fillable = [
        'development_id',
        'title',
        'title_ar',
    ];
}
