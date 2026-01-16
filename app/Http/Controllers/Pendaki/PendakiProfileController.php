<?php
namespace App\Http\Controllers\Pendaki;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pendaki;
use Illuminate\Support\Facades\Storage; // Untuk menghapus/menyimpan file
use Illuminate\Validation\Rule; // Untuk validasi unique yang mengabaikan ID saat ini

class PendakiProfileController extends Controller
{
    // Menampilkan form profil pendaki
    public function show()
    {
        $pendaki = Auth::user()->pendaki;
        if (!$pendaki) {
            return redirect()->route('dashboard')->withErrors(['error' => 'Data pendaki tidak ditemukan.']);
        }
        if ((int)$pendaki->is_verified === -1) {
            return redirect()->route('dashboard')->withErrors(['error' => 'Pendaftaran pendaki Anda ditolak oleh admin. Ajukan ulang data jika diperlukan.']);
        }
        return view('pendaki.detail', [
            'pendaki' => $pendaki,
            'blacklisted' => $pendaki->isBlacklistActive(),
            'user' => Auth::user(),
        ]);
    }
    // Memproses update data profil
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        /** @var Pendaki|null $pendaki */
        $pendaki = $user?->pendaki;

        if (!$pendaki) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Data pendaki tidak ditemukan.']);
        }
        // 1. Validasi Data
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('pendakis', 'email')->ignore($pendaki->id),
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'nomor_identitas' => ['required', 'string', 'max:255', Rule::unique('pendakis', 'nomor_identitas')->ignore($pendaki->id)],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'foto_identitas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'usia' => 'required|integer|min:1',
            'berat_badan' => 'required|integer|min:1',
            'tinggi_badan' => 'required|integer|min:1',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:255',
        ]);
        // 2. Logika File Upload
        if ($request->hasFile('foto_identitas')) {
            // Hapus foto lama jika ada
            if ($pendaki->foto_identitas) {
                Storage::disk('public')->delete($pendaki->foto_identitas);
            }
            // Simpan foto baru
            $validated['foto_identitas'] = $request->file('foto_identitas')->store('identitas_pendaki', 'public');
        }
        // 3. Update Data Profil (set is_verified kembali ke 0 agar perlu verifikasi admin)
        $pendakiData = collect($validated)->except(['username', 'password', 'password_confirmation'])->toArray();
        $pendaki->update(array_merge($pendakiData, ['is_verified' => 0]));
        // 4. Sinkronkan nama/email di tabel users agar login tetap konsisten
        $userData = [
            'email' => $validated['email'],
            'username' => $validated['username'],
        ];
        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }
        $user->update($userData);
        return redirect()->route('profil.show')->with('success', 'Profil berhasil diperbarui. Menunggu verifikasi dari Admin.');
    }
}
