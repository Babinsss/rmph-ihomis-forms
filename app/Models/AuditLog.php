<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'staff_name',
        'username',
        'action',
        'hospital_number',
        'patient_name',
        'details',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record an audit event safely without breaking core admitting flows.
     *
     * @param  array{staff_name?: string, username?: string|null, hospital_number?: string|null, patient_name?: string|null, details?: string|null}  $meta
     */
    public static function record(
        string $action,
        ?User $user = null,
        ?Request $request = null,
        array $meta = [],
    ): void {
        try {
            $req = $request ?? (app()->bound('request') ? app('request') : null);
            static::query()->create([
                'user_id' => $user?->id,
                'staff_name' => $meta['staff_name'] ?? $user?->name ?? 'UNKNOWN',
                'username' => $meta['username'] ?? $user?->username,
                'action' => $action,
                'hospital_number' => $meta['hospital_number'] ?? null,
                'patient_name' => $meta['patient_name'] ?? null,
                'details' => $meta['details'] ?? null,
                'ip_address' => $req?->ip(),
                'user_agent' => $req ? mb_substr((string) $req->userAgent(), 0, 500) : null,
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Never block admitting workflow on audit log write failure
        }
    }
}
