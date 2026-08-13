<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class AdminComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $complaints = $query->latest()->paginate(10)->withQueryString();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status' => 'required|in:pending,process,resolved',
            'admin_response' => 'nullable|string|max:1000',
        ]);

        $complaint->update([
            'status' => $request->status,
            'admin_response' => $request->admin_response,
            'status_updated_at' => now(),
        ]);

        $statusText = [
            'pending' => 'Pending',
            'process' => 'Diproses',
            'resolved' => 'Selesai',
        ][$request->status];

        return redirect()->back()->with('success', "Status pengaduan berhasil diperbarui menjadi '{$statusText}'!");
    }
}
