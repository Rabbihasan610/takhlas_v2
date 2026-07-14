<?php

namespace App\Models\Workshops;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkshopList extends Model
{
    use HasFactory, LangDb;

    protected $table = 'workshop_lists';

    protected $fillable = [
        'workshop_id',
        'title',
        'title_ar',
    ];
}
