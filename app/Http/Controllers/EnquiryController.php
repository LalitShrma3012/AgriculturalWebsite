<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    //

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Enquiry::create($validatedData);

        return redirect()->back()->with(
            'success',
            'Your enquiry has been submitted successfully!'
        );
    }

    public function showEnquiries()
    {
        $enquiries = Enquiry::latest()->get();

        return view('admin.enquiries', compact('enquiries'));
    }

    public function resolve(Enquiry $enquiry){

        $enquiry->status = 'resolved';
        $enquiry->save();

        return back()->with('success', 'Enquiry marked as resolved.');
    }
}
