<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use Illuminate\Http\Request;

class AdminLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = LetterRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('letter_type', $request->type);
        }

        $letters = $query->latest()->paginate(10)->withQueryString();

        return view('admin.letters.index', compact('letters'));
    }

    public function approve(Request $request, LetterRequest $letter)
    {
        $romanMonth = $this->getRomanMonth(now()->month);
        $year = now()->year;
        $letterNumber = "470/" . str_pad($letter->id, 3, '0', STR_PAD_LEFT) . "/RT05/RW02/{$romanMonth}/{$year}";

        $letter->update([
            'status' => 'approved',
            'letter_number' => $letterNumber,
            'admin_note' => $request->admin_note ?? 'Pengajuan disetujui. Surat pengantar telah diterbitkan.',
            'processed_at' => now(),
        ]);

        return redirect()->back()->with('success', "Surat Pengantar No. {$letterNumber} berhasil disetujui!");
    }

    public function reject(Request $request, LetterRequest $letter)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ], [
            'admin_note.required' => 'Mohon berikan alasan penolakan surat pengantar.',
        ]);

        $letter->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
            'processed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan surat pengantar berhasil ditolak.');
    }

    public function print(LetterRequest $letter)
    {
        if ($letter->status !== 'approved') {
            return redirect()->back()->with('error', 'Hanya surat pengantar yang sudah disetujui yang dapat dicetak.');
        }

        $letter->load('user');

        return view('admin.letters.print', compact('letter'));
    }

    private function getRomanMonth($month)
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $map[$month] ?? 'VIII';
    }
}
