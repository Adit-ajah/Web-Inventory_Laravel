<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Product Model
 *
 * Model untuk tabel products.
 * Menerapkan: SoftDeletes, HasAuditLog Trait, Eloquent Relationships
 *
 * @property int    $id
 * @property int    $category_id
 * @property string $name
 * @property string $sku
 * @property string $description
 * @property float  $price
 * @property int    $stock
 * @property int    $min_stock
 * @property string $unit
 * @property string $image
 * @property bool   $is_active
 *
 * @package App\Models
 */
class Product extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog;

    /**
     * Nama tabel database
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * Field yang dapat diisi massal (mass assignment)
     * Menerapkan: Array (poin f)
     *
     * @var array<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'price',
        'stock',
        'min_stock',
        'unit',
        'image',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * Cast tipe data otomatis
     * Menerapkan: Tipe data yang sesuai (poin d)
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price'     => 'float',
        'stock'     => 'integer',
        'min_stock' => 'integer',
        'is_active' => 'boolean',
        'deleted_at'=> 'datetime',
    ];

    /**
     * Nilai default untuk field
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'stock'     => 0,
        'min_stock' => 5,
        'is_active' => true,
    ];

    // =============================================
    // RELATIONSHIPS (Relasi Antar Model)
    // =============================================

    /**
     * Produk milik satu kategori
     * Menerapkan: Eloquent belongsTo relationship
     *
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Produk memiliki banyak transaksi
     * Menerapkan: Eloquent hasMany relationship
     *
     * @return HasMany
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'product_id');
    }

    // =============================================
    // ACCESSORS & MUTATORS
    // =============================================

    /**
     * Format harga ke format Rupiah
     * Accessor (poin e - method)
     *
     * @return string Harga terformat
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Cek apakah stok di bawah minimum
     * Menerapkan: if-else (poin d)
     *
     * @return bool
     */
    public function getLowStockAttribute(): bool
    {
        // Percabangan: cek stok minimum
        if ($this->stock <= 0) {
            return true;
        } elseif ($this->stock <= $this->min_stock) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Ambil label status stok
     *
     * @return string Status stok dengan warna badge
     */
    public function getStockStatusAttribute(): string
    {
        // Percabangan multiple kondisi
        if ($this->stock <= 0) {
            return 'Habis';
        } elseif ($this->stock <= $this->min_stock) {
            return 'Menipis';
        } else {
            return 'Tersedia';
        }
    }

    /**
     * URL gambar produk
     *
     * @return string URL gambar atau placeholder
     */
    public function getImageUrlAttribute(): string
    {
        // Cek apakah ada file gambar
        if ($this->image && file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }

        return asset('images/no-image.png');
    }

    // =============================================
    // SCOPES (Query Scopes)
    // =============================================

    /**
     * Scope untuk produk aktif
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk produk stok rendah
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    /**
     * Scope pencarian berdasarkan keyword
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @param  string                                $keyword
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('sku', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%");
        });
    }

    // =============================================
    // STATIC METHODS
    // =============================================

    /**
     * Generate SKU unik otomatis
     * Menerapkan: Method statis (poin e)
     *
     * @param  string $prefix Prefix SKU (default: PRD)
     * @return string SKU yang digenerate
     */
    public static function generateSku(string $prefix = 'PRD'): string
    {
        // Loop untuk memastikan SKU unik (poin d - pengulangan)
        do {
            $sku = $prefix . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('sku', $sku)->exists());

        return $sku;
    }
}
