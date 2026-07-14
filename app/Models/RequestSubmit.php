<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestSubmit extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function development()
    {
        return $this->belongsTo(Development::class,'development_id');
    }

}
