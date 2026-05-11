<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function apply()
    {
        return view('student.apply'); // we'll create this later or just return a dummy response
    }

    public function submitApplication(Request $request)
    {
        $application = new ScholarshipApplication();
        $application->user_id = auth()->id();
        $application->status = 'pending_institution';
        $application->data = $request->all(); // save all form data into mongo document
        $application->save();

        return redirect()->route('dashboard')->with('success', 'Application submitted successfully.');
    }

    public function status()
    {
        $applications = ScholarshipApplication::where('user_id', auth()->id())->get();
        return view('student.status', compact('applications'));
    }

    public function downloadLatestPdf()
    {
        $application = ScholarshipApplication::where('user_id', auth()->id())
            ->latest('created_at')
            ->first();

        if (! $application) {
            return redirect()->route('student.status')->with('error', 'No application is available for download.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML(
            '<h1>Application details for ' . auth()->user()->name . '</h1>' .
            '<p>Status: ' . $application->status . '</p>'
        );

        return $pdf->download('application_'.$application->id.'.pdf');
    }

    public function downloadPdf($id)
    {
        $application = ScholarshipApplication::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        // This is a dummy data generation for PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML('<h1>Application details for ' . auth()->user()->name . '</h1><p>Status: ' . $application->status . '</p>');
        return $pdf->download('application_'.$id.'.pdf');
    }
}
