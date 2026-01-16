<?php
namespace App\Http\Controllers;
use App\Models\Pendaki;

class BlacklistController extends Controller
{
    public function index()
    {
        // Pendaki dengan status blacklist
        $blacklists = Pendaki::where('is_blacklisted', true)
            ->orderBy('blacklist_start', 'desc')
            ->get();

        return view('blacklist.index', compact('blacklists'));
    }
}
