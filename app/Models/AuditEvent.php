<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AuditEvent extends Model
{
    public $timestamps = false;

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new LogicException('سجلات التدقيق غير قابلة للتعديل.');
        });

        static::deleting(function (): void {
            throw new LogicException('سجلات التدقيق غير قابلة للحذف.');
        });
    }

    protected $fillable = [
        'actor_user_id',
        'department',
        'event_key',
        'subject_type',
        'subject_id',
        'before_values',
        'after_values',
        'reason',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'before_values' => 'array',
            'after_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
