<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $table = 'logs';

    protected $fillable = ['user_id', 'action', 'details', 'ip'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, ?string $details = null, ?int $userId = null): void
    {
        self::create([
            'user_id' => $userId ?? optional(auth()->user())->id,
            'action' => $action,
            'details' => $details,
            'ip' => request()->ip(),
        ]);
    }
}
