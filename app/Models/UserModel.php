<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserModel extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'name', 'email', 'avatar', 'phone', 'nid', 'password', 'role', 'supervisor_id','is_active'
    ];
    public function supervisor():BelongsTo
    {
        return $this->belongsTo(User::class,'supervisor_id');
    }
}
