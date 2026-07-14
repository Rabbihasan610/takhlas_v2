<?php

namespace App\Models;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory, LangDb;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'country',
        'message',
        'status',
    ];
}
