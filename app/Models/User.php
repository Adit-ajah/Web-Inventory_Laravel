<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 *
 * Model autentikasi user dengan manajemen role.
 * Extends Authenticatable (Inheritance dari Laravel - poin h)
 *
 * @property int    $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role      'admin' atau 'staff'
 * @property bool   $is_active
 *
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Konstanta role yang tersedia
     * Menerapkan: Array konstanta (poin f)
     */
    public const ROLES = ['admin', 'staff'];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_STAFF = 'staff';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // =============================================
    // RELATIONSHIPS
    // =============================================

    /**
     * User memiliki banyak transaksi
     *
     * @return HasMany
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    // =============================================
    // ROLE METHODS (Polymorphism - poin h)
    // =============================================

    /**
     * Cek apakah user adalah admin
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Cek apakah user adalah staff
     *
     * @return bool
     */
    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    /**
     * Cek apakah user aktif
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Ambil label role dalam Bahasa Indonesia
     * Menerapkan: if-else percabangan (poin d)
     *
     * @return string
     */
    public function getRoleLabelAttribute(): string
    {
        // Percabangan switch/if untuk role
        if ($this->role === self::ROLE_ADMIN) {
            return 'Administrator';
        } elseif ($this->role === self::ROLE_STAFF) {
            return 'Staff Gudang';
        } else {
            return 'User';
        }
    }

    /**
     * URL avatar user
     *
     * @return string URL avatar atau default
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // Gunakan UI Avatars sebagai fallback
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=6366f1&color=fff";
    }

    // =============================================
    // SCOPES
    // =============================================

    /**
     * Scope user aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope berdasarkan role
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}
