<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
        use SoftDeletes;


    protected $table = 'tasks';

    protected $fillable = [
        'uuid',
        'titulo',
        'descricao',
        'status',
        'user_id',
        'created_at',
        'data_finalizada',
        'update_at',
        'delete_at',
    ];


      public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
