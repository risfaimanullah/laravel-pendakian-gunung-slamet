<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaki;

class BlacklistManagementController extends Controller
{
    public function index()
    {
        $blacklists = Pendaki::where('is_blacklisted', true)
            ->orderBy('blacklist_start', 'desc')
            ->paginate(10);

        return view('admin.blacklist.index', compact('blacklists'));
    }
    public function create(Request $request)
    {
        $pendakiId = $request->query('pendaki_id');
        if (!$pendakiId) {
            return redirect()->route('admin.pendaki.index')->withErrors('Pendaki tidak ditemukan.');
        }
        $pendaki = Pendaki::findOrFail($pendakiId);
        return view('admin.blacklist.create', compact('pendaki'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pendaki_id' => 'required|exists:pendakis,id',
            'alasan' => 'required|string|max:500',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);
        $pendaki = Pendaki::findOrFail($validated['pendaki_id']);
        $pendaki->update([
            'is_blacklisted' => true,
            'is_verified' => 0,
            'blacklist_reason' => $validated['alasan'],
            'blacklist_start' => $validated['tanggal_mulai'],
            'blacklist_end' => $validated['tanggal_berakhir'],
        ]);

        return redirect()->route('admin.blacklist.index')->with('success', 'Pendaki berhasil diblacklist.');
    }
    public function destroy(Pendaki $pendaki)
    {
        $pendaki->update([
            'is_blacklisted' => false,
            'is_verified' => 1,
            'blacklist_reason' => null,
            'blacklist_start' => null,
            'blacklist_end' => null,
        ]);
        return redirect()->route('admin.blacklist.index')->with('success', 'Blacklist dicabut.');
    }
}
