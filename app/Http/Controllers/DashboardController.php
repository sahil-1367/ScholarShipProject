<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'student') {
            $applications = ScholarshipApplication::where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->get();

            $totalApplications = $applications->count();
            $verifiedRecords = $applications->where('status', 'approved')->count();
            $pendingApproval = $applications->whereIn('status', ['pending_institution', 'pending_state'])->count();
            $documentsUploaded = $applications->count();

            return view('dashboard.student', compact(
                'applications',
                'totalApplications',
                'verifiedRecords',
                'pendingApproval',
                'documentsUploaded'
            ));
        } elseif ($user->role === 'institution') {
            return view('dashboard.institution');
        } elseif ($user->role === 'state_authority') {
            return view('dashboard.state_authority');
        } elseif ($user->role === 'super_admin') {
            return view('dashboard.admin');
        }

        // Fallback for no role (or default user)
        return view('dashboard');
    }
}
