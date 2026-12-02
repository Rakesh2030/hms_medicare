<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function appointments() { return view('backend.submissions.appointments', ['appointments' => Appointment::latest()->paginate(20)]); }
    public function contacts() { return view('backend.submissions.contacts', ['contacts' => ContactMessage::latest()->paginate(20)]); }
    public function updateAppointment(Request $request, Appointment $appointment) { $appointment->update($request->validate(['status' => 'required|in:New,Confirmed,Completed,Cancelled'])); return back()->with('success', 'Appointment updated.'); }
    public function updateContact(Request $request, ContactMessage $contact) { $contact->update($request->validate(['status' => 'required|in:New,Read,Resolved'])); return back()->with('success', 'Message updated.'); }
    public function destroyAppointment(Appointment $appointment) { $appointment->delete(); return back()->with('success', 'Appointment deleted.'); }
    public function destroyContact(ContactMessage $contact) { $contact->delete(); return back()->with('success', 'Message deleted.'); }
}
