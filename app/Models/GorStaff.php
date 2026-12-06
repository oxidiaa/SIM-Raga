<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GorStaff extends Model
{
    protected $table = 'gor_staff';

    protected $fillable = [
        'user_id',
        'gor_id',
        'position',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gor(): BelongsTo
    {
        return $this->belongsTo(Gor::class);
    }
}
