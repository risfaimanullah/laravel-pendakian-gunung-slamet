<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaki extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pendaki',
        'user_id',
        'id_kewarganegaraan',
        'id_identitas',
        'foto_identitas',
        'nama_lengkap',
        'nomor_identitas',
        'no_telepon',
        'email',
        'email_verified_at',
        'jenis_kelamin',
        'usia',
        'berat_badan',
        'tinggi_badan',
        'alamat',
        'is_verified',
        'is_blacklisted',
        'blacklist_reason',
        'blacklist_start',
        'blacklist_end',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'usia' => 'integer',
        'berat_badan' => 'integer',
        'tinggi_badan' => 'integer',
        'is_blacklisted' => 'boolean',
        'blacklist_start' => 'date',
        'blacklist_end' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'pendaki_id', 'id');
    }

     // Cek apakah blacklist masih aktif pada tanggal hari ini.
    public function isBlacklistActive(): bool
    {
        if (!$this->is_blacklisted) {
            return false;
        }

        if (is_null($this->blacklist_end)) {
            return true;
        }

        return $this->blacklist_end->isToday() || $this->blacklist_end->isFuture();
    }
}
