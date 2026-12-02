<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function appointment(Request $request)
    {
        $data = $request->validate(['name'=>'required|string|max:255','email'=>'required|email','phone'=>'required|string|max:30','date'=>'required|date|after_or_equal:today','department'=>'required|string|max:255','doctor'=>'required|string|max:255','message'=>'nullable|string']);
        $data['preferred_date'] = $data['date'];
        unset($data['date']);
        Appointment::create($data);
        return back()->with('success', 'Your appointment request has been received. Our team will contact you shortly.');
    }
    public function contact(Request $request)
    {
        ContactMessage::create($request->validate(['name'=>'required|string|max:255','email'=>'required|email','subject'=>'required|string|max:255','message'=>'required|string|min:20']));
        return back()->with('success', 'Your message has been sent successfully.');
    }
}
