<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Transaction Model
 *
 * Model untuk transaksi stok masuk/keluar.
 * Menerapkan: BelongsTo relationships, computed attributes
 *
 * @property int    $id
 * @property int    $user_id
 * @property int    $product_id
 * @property string $type        'in' atau 'out'
 * @property int    $quantity
 * @property float  $price
 * @property float  $total_price
 * @property string $reference_no
 * @property string $notes
 *
 * @package App\Models
 */
class Transaction extends Model
{
    use HasFactory, HasAuditLog;

    protected $table = 'transactions';

    /**
     * Field yang dapat diisi massal
     * Menerapkan: Array (poin f)
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'type',
        'quantity',
        'price',
        'total_price',
        'reference_no',
        'notes',
        'created_by',
    ];

    /**
     * Cast tipe data
     * @var array<string, string>
     */
    protected $casts = [
        'quantity'    => 'integer',
        'price'       => 'float',
        'total_price' => 'float',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    // =============================================
    // RELATIONSHIPS
    // =============================================

    /**
     * Transaksi dilakukan oleh satu user
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Transaksi untuk satu produk
     *
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // =============================================
    // ACCESSORS
    // =============================================

    /**
     * Format total harga ke Rupiah
     *
     * @return string
     */
    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Label tipe transaksi dalam Bahasa Indonesia
     * Menerapkan: if-else percabangan (poin d)
     *
     * @return string
     */
    public function getTypeLabelAttribute(): string
    {
        // Percabangan berdasarkan tipe transaksi
        if ($this->type === 'in') {
            return 'Stok Masuk';
        } elseif ($this->type === 'out') {
            return 'Stok Keluar';
        } else {
            return 'Tidak Diketahui';
        }
    }

    /**
     * Warna badge tipe transaksi
     *
     * @return string CSS class badge
     */
    public function getTypeBadgeColorAttribute(): string
    {
        return $this->type === 'in' ? 'success' : 'danger';
    }

    // =============================================
    // SCOPES
    // =============================================

    /**
     * Scope filter berdasarkan tipe
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @param  string                                $type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope filter berdasarkan rentang tanggal
     */
    public function scopeDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
    }

    // =============================================
    // STATIC METHODS
    // =============================================

    /**
     * Generate nomor referensi unik
     * Menerapkan: Static method, string manipulation (poin e)
     *
     * @param  string $type Tipe transaksi ('in' atau 'out')
     * @return string Nomor referensi
     */
    public static function generateReferenceNo(string $type): string
    {
        // Array prefix berdasarkan tipe
        $prefixes = [
            'in'  => 'TRX-IN',
            'out' => 'TRX-OUT',
        ];

        $prefix = $prefixes[$type] ?? 'TRX';
        $date   = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));

        return "{$prefix}-{$date}-{$random}";
    }
}
