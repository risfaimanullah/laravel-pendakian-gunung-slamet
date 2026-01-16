<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function create()
    {
        $admins = User::where('role', 'admin')->orderBy('created_at', 'desc')->get();
        return view('admin.admins.create', compact('admins'));
    }
    public function index()
    {
        $admins = User::where('role', 'admin')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.admins.index', compact('admins'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }
    public function edit(User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(404);
        }
        return view('admin.admins.edit', compact('admin'));
    }
    public function update(Request $request, User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(404);
        }

        $data = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $admin->getKey(),
            'email' => 'required|email|max:255|unique:users,email,' . $admin->getKey(),
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        $admin->username = $data['username'];
        $admin->email = $data['email'];
        if (!empty($data['password'])) {
            $admin->password = Hash::make($data['password']);
        }
        $admin->role = 'admin';
        $admin->save();
        return redirect()->route('admin.admins.index')->with('success', 'Admin berhasil diperbarui.');
    }
    public function destroy(User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(404);
        }
        if (Auth::id() === $admin->getKey()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }
        $admin->delete();
        return redirect()->route('admin.admins.index')->with('success', 'Admin berhasil dihapus.');
    }
}

