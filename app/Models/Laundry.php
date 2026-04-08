<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laundry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'berat',
        'jenis_layanan',
        'metode_pembayaran',
        'antar_jemput',
        'bukti_pembayaran',
        'tanggal_jemput',
        'jam_jemput',
        'status',
        'catatan',
        'harga',
        'tanggal_order',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_order' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'tanggal_jemput' => 'date',
        'berat' => 'float',
        'harga' => 'float',
    ];

    /**
     * Get the user that owns the laundry order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the status label in Indonesian.
     */
    public function getStatusLabel()
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'proses' => 'Sedang Diproses',
            'selesai' => 'Selesai',
            'diambil' => 'Diambil',
            default => $this->status,
        };
    }

    /**
     * Get the service type label in Indonesian.
     */
    public function getJenisLayananLabel()
    {
        return match ($this->jenis_layanan) {
            'cuci' => 'Cuci',
            'gosok' => 'Gosok',
            'cuci_gosok' => 'Cuci dan Gosok',
            default => str_replace('_', ' ', $this->jenis_layanan),
        };
    }

    /**
     * Get the payment method label in Indonesian.
     */
    public function getMetodePembayaranLabel()
    {
        return match ($this->metode_pembayaran) {
            'transfer' => 'Transfer Bank',
            'tunai' => 'Tunai',
            default => $this->metode_pembayaran,
        };
    }

    /**
     * Get the delivery method label in Indonesian.
     */
    public function getAntarJemputLabel()
    {
        return match ($this->antar_jemput) {
            'antar' => 'Antar',
            'jemput' => 'Jemput',
            'ambil_sendiri' => 'Ambil Sendiri',
            default => $this->antar_jemput,
        };
    }
}
