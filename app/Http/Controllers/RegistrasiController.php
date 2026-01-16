<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Models\Pendaki;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistrasiController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(RegisterRequest $request)
    {
        // Buat akun user
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pendaki',
        ]);
        // Buat kode pendaki otomatis dan pastikan unik
        do {
            $kode = Str::upper(Str::random(6));
        } while (Pendaki::where('kode_pendaki', $kode)->exists());
        // Upload foto identitas jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_identitas')) {
            $fotoPath = $request->file('foto_identitas')->store('identitas_pendaki', 'public');
        }
        // Simpan data pendaki sesuai skema migrasi
        Pendaki::create([
            'kode_pendaki'       => $kode,
            'user_id'            => $user->id,
            'id_kewarganegaraan' => $request->input('id_kewarganegaraan', 'WNI'),
            'id_identitas'       => $request->input('id_identitas', 'KTP'),
            'foto_identitas'     => $fotoPath,

            'nama_lengkap'       => $request->nama_lengkap,
            'nomor_identitas'    => $request->nomor_identitas,
            'no_telepon'         => $request->no_telepon,
            'email'              => $request->email,
            'email_verified_at'  => null,

            'jenis_kelamin'      => $request->jenis_kelamin,
            'usia'               => $request->usia,
            'berat_badan'        => $request->berat_badan,
            'tinggi_badan'       => $request->tinggi_badan,
            'alamat'             => $request->alamat,

            // mulai dengan status menunggu persetujuan admin
            'is_verified'        => 0,
        ]);
        return redirect()->route('login')->with('success', 'Registrasi berhasil. Akun menunggu persetujuan admin, silakan login untuk melihat status.');
    }
}
