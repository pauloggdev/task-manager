<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'uuid',
        'name',
        'email',
        'password',
        'funcao',
        'telefone',
        'created_at',
        'update_at',
        'delete_at',
    ];

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'user_permissions',  // nome da tabela pivot
            'user_id',           // chave do user na pivot
            'permission_id'      // chave da permissao na pivot
        );
    }
}
