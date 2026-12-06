<?php

namespace App\Models;

use App\Enums\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDepartment extends Model
{
    public static int $cacheVersion = 0;

    protected $table = 'department_user';

    protected static function booted(): void
    {
        static::saved(fn (): int => ++self::$cacheVersion);
        static::deleted(fn (): int => ++self::$cacheVersion);
    }

    protected $fillable = [
        'user_id',
        'department',
    ];

    protected function casts(): array
    {
        return [
            'department' => Department::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
