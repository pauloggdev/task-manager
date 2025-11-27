<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPermissions extends Model
{
    
    public $timestamps = false;


    protected $table = 'user_permissions';

    protected $fillable = [
        'user_id',
        'permission_id',
    ];
}
