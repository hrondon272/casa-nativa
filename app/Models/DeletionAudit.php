<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeletionAudit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'original_id',
        'type',
        'roles',
        'name',
        'email',
        'phone',
        'deleted_by',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'roles' => 'array',
            'deleted_at' => 'datetime',
        ];
    }
}
