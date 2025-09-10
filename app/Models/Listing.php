<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Listing extends Model
{
    protected $table ="listings";
    protected $fillable = [
        'psu_number',
        'psu_id',
        'interviewer_id',
        'household_number',
        'hhh_name',
        'hhh_father_husband',
        'hhh_mother',
        'hhh_gender',
        'hhh_age',
        'hhh_occupation',
        'hh_address',
        'hh_phone',
        'hh_members',
        'hh_elderly_live',
        'number_of_hh_elderly',
        'hh_elderly_name',
        'hh_elderly_age',
        'comments',
    ];

    public function interviewer():BelongsTo{
        return $this->BelongsTo(User::class,'interviewer_id');
    }
}
