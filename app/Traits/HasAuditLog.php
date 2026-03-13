<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * HasAuditLog Trait
 *
 * Trait untuk menambahkan fitur audit log pada model.
 * Menerapkan: Traits / Reusable code (poin h & e)
 *
 * @package App\Traits
 */
trait HasAuditLog
{
    /**
     * Boot trait - otomatis saat model diinisialisasi
     *
     * @return void
     */
    public static function bootHasAuditLog(): void
    {
        // Sebelum create: catat user yang membuat
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
            }
        });

        // Sebelum update: catat user yang mengupdate
        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }

    /**
     * Format tanggal buat menjadi format Indonesia
     *
     * @return string Tanggal terformat
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        // Penggunaan Carbon untuk format tanggal
        return Carbon::parse($this->created_at)
            ->locale('id')
            ->isoFormat('D MMMM YYYY, HH:mm');
    }

    /**
     * Cek apakah record dibuat dalam 24 jam terakhir
     *
     * @return bool
     */
    public function isRecentlyCreated(): bool
    {
        // Percabangan if-else (poin d)
        if ($this->created_at === null) {
            return false;
        }

        return $this->created_at->diffInHours(now()) < 24;
    }
}
