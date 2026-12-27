<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'student_id',
    'full_name',
    'nim_or_id',
    'email',
    'user_id',
    'division_first',
    'division_second',
    'division_first_id',
    'division_second_id',
    'motivation',
    'notes',
    'status',
    'stage_note',
    'reviewed_by',
    'reviewed_at',
])]
class Registration extends Model
{
    public const STATUSES = ['pending', 'review', 'interview', 'accepted', 'rejected'];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function divisionFirst(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_first_id');
    }

    public function divisionSecond(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_second_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
