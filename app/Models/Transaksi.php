<?php
// app/Models/Transaksi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $guarded = [];

    protected $casts = [
        'jumlah'   => 'decimal:2',
        'tanggal'  => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function kategoriList(): array
    {
        return [
            'pemasukan'  => ['Gaji', 'Freelance', 'Investasi', 'Bonus', 'Lainnya'],
            'pengeluaran' => ['Makanan', 'Transport', 'Belanja', 'Tagihan', 'Hiburan', 'Kesehatan', 'Pendidikan', 'Lainnya'],
        ];
    }
}
