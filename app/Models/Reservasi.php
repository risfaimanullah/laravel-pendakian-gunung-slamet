<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_reservasi',
        'pendaki_id',
        'nama',
        'usia',
        'no_telepon',
        'no_telepon_darurat',
        'alamat',
        'jumlah_anggota',
        'jenis_kegiatan',
        'anggota_data',
        'surat_sehat',
        'tanggal_naik',
        'tanggal_turun',
        'status',
        'alasan_penolakan',
        'laporan_mendaki',
        'laporan_mendaki_at',
        'metode_pembayaran',
        'bukti_pembayaran',
    ];

    public function pendaki()
    {
        return $this->belongsTo(Pendaki::class, 'pendaki_id');
    }

    protected $casts = [
        'anggota_data' => 'array',
        'laporan_mendaki_at' => 'datetime',
    ];
}
