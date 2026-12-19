<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    /**
     * Menampilkan daftar pelanggan, staff gudang, dan owner.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->whereIn('role', ['pelanggan', 'staff_gudang', 'owner']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengguna = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    /**
     * Menampilkan form tambah pengguna internal.
     */
    public function create()
    {
        return view('admin.pengguna.create');
    }

    /**
     * Menyimpan akun Staff Gudang atau Owner baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['staff_gudang', 'owner'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_telepon' => $validated['no_telepon'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'status' => true,
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pelanggan, staff gudang, atau owner.
     */
    public function edit(string $id)
    {
        $pengguna = User::whereIn('role', [
            'pelanggan',
            'staff_gudang',
            'owner'
        ])->findOrFail($id);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    /**
     * Memperbarui data pelanggan, staff gudang, atau owner.
     */
    public function update(Request $request, string $id)
    {
        $pengguna = User::whereIn('role', [
            'pelanggan',
            'staff_gudang',
            'owner'
        ])->findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($pengguna->id_user, 'id_user'),
            ],

            'no_telepon' => ['nullable', 'string', 'max:20'],

            'role' => [
                'required',
                Rule::in(['pelanggan', 'staff_gudang', 'owner'])
            ],

            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $pengguna->nama = $validated['nama'];
        $pengguna->email = $validated['email'];
        $pengguna->no_telepon = $validated['no_telepon'] ?? null;
        $pengguna->role = $validated['role'];

        if (!empty($validated['password'])) {
            $pengguna->password = Hash::make($validated['password']);
        }

        $pengguna->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun.
     */
    public function toggleStatus(string $id)
    {
        $pengguna = User::whereIn('role', [
            'pelanggan',
            'staff_gudang',
            'owner'
        ])->findOrFail($id);

        $pengguna->status = !$pengguna->status;
        $pengguna->save();

        $pesan = $pengguna->status
            ? 'Akun berhasil diaktifkan.'
            : 'Akun berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', $pesan);
    }
}
