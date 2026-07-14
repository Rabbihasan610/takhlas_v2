<?php

namespace App\Models;

use App\Traits\LangDb;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyBorad extends Model
{
    use HasFactory, LangDb;

    protected $guarded = ['id'];

    public function details()
    {
        return $this->hasMany(CompanyBoardDetails::class, 'company_board_id', 'id');
    }

}
