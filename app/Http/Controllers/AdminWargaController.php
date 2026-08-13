<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminWargaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'warga');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'verified') {
                $query->where('is_verified', true);
            } elseif ($request->status === 'unverified') {
                $query->where('is_verified', false);
            }
        }

        $wargas = $query->latest()->paginate(10)->withQueryString();

        return view('admin.warga.index', compact('wargas'));
    }

    public function verify(User $user)
    {
        $user->update(['is_verified' => true]);

        // Auto-generate current month due for newly verified citizen
        $currentMonth = 'Agustus 2026';
        \App\Models\Due::firstOrCreate([
            'user_id' => $user->id,
            'month_year' => $currentMonth,
        ], [
            'amount' => 50000,
            'status' => 'unpaid',
        ]);

        return redirect()->back()->with('success', "Akun warga {$user->name} berhasil diverifikasi!");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|digits:16|unique:users,nik',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'password' => 'required|string|min:6',
        ], [
            'nik.digits' => 'NIK harus berjumlah 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'email.unique' => 'Email ini sudah terdaftar.',
        ]);

        User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => 'warga',
            'is_verified' => true,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Data Warga baru berhasil ditambahkan!');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nik' => 'required|string|digits:16|unique:users,nik,' . $user->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $data = [
            'nik' => $request->nik,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_verified' => $request->has('is_verified'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', "Data warga {$user->name} berhasil diperbarui!");
    }

    public function destroy(User $user)
    {
        $name = $user->name;
        $user->delete();

        return redirect()->back()->with('success', "Data warga {$name} berhasil dihapus.");
    }
}
