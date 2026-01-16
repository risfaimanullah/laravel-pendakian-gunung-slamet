<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Reservasi;

class ReservasiHistoryController extends Controller
{
    public function index()
    {
        $reservasis = Reservasi::with('pendaki')
            ->where('status', 3) // Selesai
            ->latest('tanggal_turun')
            ->paginate(10);

        return view('admin.reservasi.history', compact('reservasis'));
    }

    public function show(Reservasi $reservasi)
    {
        $reservasi->load('pendaki');
        return view('admin.reservasi.history-show', compact('reservasi'));
    }
}
