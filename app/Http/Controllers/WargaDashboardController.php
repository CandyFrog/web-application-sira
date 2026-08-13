<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Models\Complaint;
use App\Models\Due;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WargaDashboardController extends Controller
{
    public function unverified()
    {
        return view('warga.unverified');
    }

    public function index()
    {
        $user = Auth::user();

        // 1. Dues current month status
        $currentMonth = 'Agustus 2026';
        $currentDue = Due::where('user_id', $user->id)->where('month_year', $currentMonth)->first();
        if (!$currentDue) {
            $currentDue = Due::create([
                'user_id' => $user->id,
                'month_year' => $currentMonth,
                'amount' => 50000,
                'status' => 'unpaid',
            ]);
        }

        // 2. Letters count
        $lettersCount = LetterRequest::where('user_id', $user->id)->count();
        $lettersPendingCount = LetterRequest::where('user_id', $user->id)->where('status', 'pending')->count();

        // 3. Complaints count
        $complaintsCount = Complaint::where('user_id', $user->id)->count();
        $recentComplaints = Complaint::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentLetters = LetterRequest::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        return view('warga.dashboard', compact(
            'currentDue',
            'lettersCount',
            'lettersPendingCount',
            'complaintsCount',
            'recentComplaints',
            'recentLetters'
        ));
    }

    public function letters()
    {
        $user = Auth::user();
        $letters = LetterRequest::where('user_id', $user->id)->latest()->get();
        return view('warga.letters.index', compact('letters'));
    }

    public function storeLetter(Request $request)
    {
        $request->validate([
            'letter_type' => 'required|string|max:255',
            'purpose' => 'required|string|min:5',
        ], [
            'letter_type.required' => 'Silakan pilih jenis surat pengantar.',
            'purpose.required' => 'Keperluan pengajuan surat wajib diisi.',
        ]);

        LetterRequest::create([
            'user_id' => Auth::id(),
            'letter_type' => $request->letter_type,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        return redirect()->route('warga.letters')
            ->with('success', 'Pengajuan Surat Pengantar berhasil dikirim! Silakan tunggu verifikasi Pengurus RT.');
    }

    public function complaints()
    {
        $user = Auth::user();
        $myComplaints = Complaint::where('user_id', $user->id)->latest()->get();
        $allComplaints = Complaint::with('user')->latest()->take(10)->get();
        return view('warga.complaints.index', compact('myComplaints', 'allComplaints'));
    }

    public function storeComplaint(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'title.required' => 'Judul pengaduan wajib diisi.',
            'description.required' => 'Deskripsi rincian pengaduan wajib diisi minimal 10 karakter.',
            'photo.image' => 'File bukti harus berupa gambar (JPG, PNG, WEBP).',
            'photo.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('complaints', 'public');
        }

        Complaint::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('warga.complaints')
            ->with('success', 'Laporan pengaduan berhasil dikirim! Pengurus RT akan segera menindaklanjuti.');
    }

    public function dues()
    {
        $user = Auth::user();
        $dues = Due::where('user_id', $user->id)->latest()->get();
        return view('warga.dues.index', compact('dues'));
    }

    public function storePaymentProof(Request $request, Due $due)
    {
        if ($due->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'notes' => 'nullable|string|max:255',
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public');

        $due->update([
            'payment_proof' => $path,
            'notes' => $request->notes ?? 'Bukti transfer diunggah warga (Menunggu konfirmasi RT)',
            'status' => 'paid',
            'payment_date' => now(),
        ]);

        return redirect()->route('warga.dues')
            ->with('success', 'Bukti pembayaran iuran berhasil diunggah! Pengurus RT telah mencatat pembayaran Anda.');
    }

    public function profile()
    {
        $user = Auth::user();
        $totalLetters = \App\Models\LetterRequest::where('user_id', $user->id)->count();
        $approvedLetters = \App\Models\LetterRequest::where('user_id', $user->id)->where('status', 'approved')->count();
        $totalComplaints = \App\Models\Complaint::where('user_id', $user->id)->count();
        $resolvedComplaints = \App\Models\Complaint::where('user_id', $user->id)->where('status', 'resolved')->count();
        $totalDues = \App\Models\Due::where('user_id', $user->id)->count();
        $paidDues = \App\Models\Due::where('user_id', $user->id)->where('status', 'paid')->count();
        return view('warga.profile', compact('user', 'totalLetters', 'approvedLetters', 'totalComplaints', 'resolvedComplaints', 'totalDues', 'paidDues'));
    }
}
