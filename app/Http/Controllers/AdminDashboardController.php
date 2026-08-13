<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LetterRequest;
use App\Models\Complaint;
use App\Models\Due;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalWarga = User::where('role', 'warga')->where('is_verified', true)->count();
        $unverifiedWarga = User::where('role', 'warga')->where('is_verified', false)->latest()->get();
        
        $pendingLetters = LetterRequest::where('status', 'pending')->count();
        $unresolvedComplaints = Complaint::whereIn('status', ['pending', 'process'])->count();
        $totalDuesCollected = Due::where('status', 'paid')->sum('amount');

        // Recent stats for cards and list queues
        $recentPendingLetters = LetterRequest::with('user')->where('status', 'pending')->latest()->take(5)->get();
        $recentComplaints = Complaint::with('user')->latest()->take(5)->get();

        // Dues per month calculation
        $duesByMonth = Due::selectRaw('month_year, SUM(amount) as total')
            ->where('status', 'paid')
            ->groupBy('month_year')
            ->get();

        return view('admin.dashboard', compact(
            'totalWarga',
            'unverifiedWarga',
            'pendingLetters',
            'unresolvedComplaints',
            'totalDuesCollected',
            'recentPendingLetters',
            'recentComplaints',
            'duesByMonth'
        ));
    }
}
