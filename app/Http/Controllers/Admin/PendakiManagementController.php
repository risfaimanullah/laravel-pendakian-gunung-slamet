<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Pendaki;
use Illuminate\Http\Request;

class PendakiManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'verified'); // pending | verified

        $pendakis = Pendaki::query()
            ->when($status === 'pending', function ($q) {
                $q->where('is_verified', 0)
                  ->where('is_blacklisted', false);
            })
            ->when($status === 'verified', function ($q) {
                $q->where('is_verified', 1)
                  ->where('is_blacklisted', false);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nomor_identitas', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);
        return view('admin.pendaki.index', [
            'pendakis' => $pendakis,
            'search' => $search,
            'status' => $status,
        ]);
    }
    // Metode untuk verifikasi
    public function verify(Pendaki $pendaki)
    {
        $pendaki->update(['is_verified' => 1]);
        return back()->with('success', "Profil {$pendaki->nama_lengkap} berhasil diverifikasi. Pendaki kini dapat membuat reservasi.");
    }
    // Metode untuk reject
    public function reject(Pendaki $pendaki)
    {
        // Tandai sebagai ditolak (is_verified = -1) data selain username dan password akan terhapus
        $pendaki->update(['is_verified' => -1]);
        return back()->with('error', "Profil {$pendaki->nama_lengkap} ditolak. Pendaki tidak bisa registrasi sebelum data baru diajukan.");
    }
    public function destroy(Pendaki $pendaki)
    {
        $pendaki->delete();
        return back()->with('success', "Data pendaki {$pendaki->nama_lengkap} dihapus.");
    }
}
