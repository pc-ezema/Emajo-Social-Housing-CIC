<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationSubmitted;
use App\Mail\ComplaintSubmitted;
use App\Mail\ContactMessageMail;
use App\Models\Application;
use App\Models\Complaint;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomePageController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.aboutUs');
    }

    public function living()
    {
        return view('pages.livingWithUs');
    }

    public function complaints()
    {
        return view('pages.complaints');
    }

    public function join()
    {
        return view('pages.joinTheTeam');
    }

    public function contact()
    {
        return view('pages.contactUs');
    }

    public function storeApplication(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female',
            'nin' => 'required|string|max:9',
            'address' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'reason' => 'required|string',
            'immigration_status' => 'required|string',
            'consent' => 'accepted'
        ]);

        // Save to DB
        $application = Application::create($validated);

        // Send email to admin (or applicant if needed)
        Mail::to("info@emajosocialhousing.co.uk")->send(new ApplicationSubmitted($application));

        return response()->json(['message' => 'Application submitted successfully']);
    }

    public function storeContactUs(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Save to DB
        $contact = ContactMessage::create($validated);

        // Send Email
        Mail::to('info@emajosocialhousing.co.uk')->send(new ContactMessageMail($contact));

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully!',
        ]);
    }

    public function storeComplaints(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'required|string|max:20',
            'complaint_type' => 'required|string',
            'other_issue' => 'nullable|string|max:255',
            'incident_date' => 'required|date',
            'complaint_details' => 'required|string',
            'reported_before' => 'required|string',
            'reference_number' => 'nullable|string|max:255',
            'desired_outcome' => 'nullable|string',
            'supporting_file' => 'nullable|file|mimes:pdf,doc,docx,odt',
            'supporting_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',
            'consent' => 'required|boolean',
        ]);

        // Handle file uploads
        if($request->hasFile('supporting_file')){
            $path = $request->file('supporting_file')->store('complaint_files', 'public');
            $validated['supporting_file'] = $path;
        }

        if($request->hasFile('supporting_image')){
            $path = $request->file('supporting_image')->store('complaint_images', 'public');
            $validated['supporting_image'] = $path;
        }

        // Save to DB
        $complaint = Complaint::create($validated);

        // Send Email
        Mail::to('info@emajosocialhousing.co.uk')->send(new ComplaintSubmitted($complaint));

        return response()->json([
            'success' => true,
            'message' => 'Complaint submitted successfully!'
        ]);
    }
}
