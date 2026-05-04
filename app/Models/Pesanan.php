<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'produk_id',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'jumlah',
        'total_harga',
        'tanggal_ambil',
        'status',
        'catatan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'jumlah' => 'integer',
        'tanggal_ambil' => 'date',
    ];

    /**
     * Get the produk for this pesanan.
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    /**
     * Get formatted total price.
     */
    public function getTotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Get status badge class.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'badge-pending',
            'diproses' => 'badge-process',
            'selesai' => 'badge-done',
            'dibatalkan' => 'badge-cancel',
            default => 'badge-pending',
        };
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => 'Menunggu',
        };
    }
}
