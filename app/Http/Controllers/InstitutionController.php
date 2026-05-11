<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function verifyList()
    {
        $applications = ScholarshipApplication::where('status', 'pending_institution')->get();
        return view('institution.verify_list', compact('applications'));
    }

    public function processVerification(Request $request, $id)
    {
        $application = ScholarshipApplication::findOrFail($id);
        $application->status = $request->action === 'approve' ? 'pending_state' : 'rejected_institution';
        $application->institution_verified_by = auth()->id();
        $application->save();

        return redirect()->route('dashboard')->with('success', 'Verification processed.');
    }
}
