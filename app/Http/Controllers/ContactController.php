<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\Property;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Handle contact request from student.
     */
    public function store(Request $request, Property $property)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_phone' => 'required|string|max:20',
            'message' => 'nullable|string',
        ]);

        ContactRequest::create([
            'property_id' => $property->id,
            'student_name' => $request->student_name,
            'student_phone' => $request->student_phone,
            'message' => $request->message,
        ]);

        return redirect()->to(url()->previous() . '#contact-form')->with('success', 'Votre demande a été envoyée. Un agent de la plateforme vous contactera sous peu.');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\ContactMessage::create($request->all());

        return redirect()->back()->with('success', 'Votre message a bien été envoyé à notre équipe.');
    }
}
