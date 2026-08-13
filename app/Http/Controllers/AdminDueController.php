<?php

namespace App\Http\Controllers;

use App\Models\Due;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDueController extends Controller
{
    public function index(Request $request)
    {
        $query = Due::with('user');

        if ($request->filled('month_year')) {
            $query->where('month_year', $request->month_year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $dues = $query->latest()->paginate(10)->withQueryString();

        $verifiedWargas = User::where('role', 'warga')->where('is_verified', true)->get();
        $totalPaid = Due::where('status', 'paid')->sum('amount');
        $totalUnpaid = Due::where('status', 'unpaid')->sum('amount');

        return view('admin.dues.index', compact('dues', 'verifiedWargas', 'totalPaid', 'totalUnpaid'));
    }

    public function generateMonthly(Request $request)
    {
        $request->validate([
            'month_year' => 'required|string|max:50',
            'amount' => 'required|numeric|min:1000',
        ]);

        $verifiedWargas = User::where('role', 'warga')->where('is_verified', true)->get();
        $createdCount = 0;

        foreach ($verifiedWargas as $warga) {
            $due = Due::firstOrCreate([
                'user_id' => $warga->id,
                'month_year' => $request->month_year,
            ], [
                'amount' => $request->amount,
                'status' => 'unpaid',
            ]);

            if ($due->wasRecentlyCreated) {
                $createdCount++;
            }
        }

        return redirect()->back()->with('success', "Tagihan iuran '{$request->month_year}' berhasil diterbitkan untuk {$createdCount} warga!");
    }

    public function storeSingle(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'month_year' => 'required|string|max:50',
            'amount' => 'required|numeric|min:1000',
            'status' => 'required|in:unpaid,paid',
            'notes' => 'nullable|string|max:255',
        ]);

        Due::create([
            'user_id' => $request->user_id,
            'month_year' => $request->month_year,
            'amount' => $request->amount,
            'status' => $request->status,
            'payment_date' => $request->status === 'paid' ? now() : null,
            'notes' => $request->notes ?? ($request->status === 'paid' ? 'Dicatat manual oleh Pengurus RT' : 'Belum dibayar'),
        ]);

        return redirect()->back()->with('success', 'Catatan iuran warga berhasil ditambahkan!');
    }

    public function togglePayment(Due $due)
    {
        if ($due->status === 'unpaid') {
            $due->update([
                'status' => 'paid',
                'payment_date' => now(),
                'notes' => 'Dikonfirmasi & dicatat oleh Pengurus RT',
            ]);
            $msg = "Pembayaran iuran {$due->month_year} untuk warga berhasil dikonfirmasi (LUNAS).";
        } else {
            $due->update([
                'status' => 'unpaid',
                'payment_date' => null,
            ]);
            $msg = "Status pembayaran iuran {$due->month_year} diubah menjadi BELUM LUNAS.";
        }

        return redirect()->back()->with('success', $msg);
    }
}
