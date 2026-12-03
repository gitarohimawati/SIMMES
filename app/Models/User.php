<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Models\Concerns\HasSimmesRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasSimmesRole;

    protected $fillable = [
        'name',
        'nik',
        'email',
        'google_id',
        'avatar',
        'password',
        'role',
        'status',
        'department',
        'bagian',
        'job_title',
        'work_location',
        'whatsapp',
        'approved_by',
        'approved_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'status' => AccountStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Generate NIK angka unik jika diperlukan (misal: 1001, 1002).
     */
    public static function nextNik(string|Role $role): string
    {
        $maxNumeric = static::pluck('nik')
            ->filter(fn ($val) => is_string($val) && preg_match('/^\d+$/', $val))
            ->map(fn ($val) => (int) $val)
            ->max();

        $nextNumber = ($maxNumeric && $maxNumeric >= 1000) ? $maxNumeric + 1 : 1001;
        while (static::where('nik', (string) $nextNumber)->exists()) {
            $nextNumber++;
        }

        return (string) $nextNumber;
    }
}
