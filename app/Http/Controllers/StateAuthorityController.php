<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;

class StateAuthorityController extends Controller
{
    public function approvalList()
    {
        $applications = ScholarshipApplication::where('status', 'pending_state')->get();
        return view('state.approval_list', compact('applications'));
    }

    public function processApproval(Request $request, $id)
    {
        $application = ScholarshipApplication::findOrFail($id);
        $application->status = $request->action === 'approve' ? 'approved' : 'rejected_state';
        $application->state_verified_by = auth()->id();
        $application->save();

        return redirect()->route('dashboard')->with('success', 'Application processed successfully.');
    }
}
