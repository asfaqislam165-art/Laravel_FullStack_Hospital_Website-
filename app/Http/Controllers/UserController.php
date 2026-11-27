<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function home(Request $request)
    {
        if ($request->user() && $request->user()->usertype === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $doctors = Doctor::take(4)->get();
        $facilities = Facility::take(4)->get();
        $reviews = Review::latest()->take(6)->get();

        return view('home', compact('doctors', 'facilities', 'reviews'));
    }

    public function index(Request $request)
    {
        if ($request->user() && $request->user()->usertype === 'admin') {
            // FIXED: Direct view return na kore admin dashboard route-e redirect korano holo
            return redirect()->route('admin.dashboard');
        }

        $userAppointments = Appointment::where('user_id', Auth::id())->latest()->get();
        return view('dashboard', compact('userAppointments'));
    }

    public function doctors()
    {
        $doctors = Doctor::all();
        return view('doctors', compact('doctors'));
    }

    public function facilities()
    {
        $facilities = Facility::all();
        return view('facilities', compact('facilities'));
    }

    public function reviews()
    {
        $reviews = Review::latest()->get();
        return view('reviews', compact('reviews'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function appointmentForm()
    {
        $doctors = Doctor::all();
        return view('appointment', compact('doctors'));
    }

    public function storeAppointment(Request $request)
    {
        // Form validation
        $request->validate([
            'doctor_id' => 'required',
            'patient_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
        ]);

        // Database-e data save korchi ebong status 'Pending' rakchi jate admin panel-e show kore
        Appointment::create([
            'doctor_id' => $request->doctor_id,
            'patient_name' => $request->patient_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'message' => $request->message,
            'status' => 'Pending', 
        ]);

        // Success message soho back path-e redirect
        return redirect()->back()->with('status', 'Appointment booked successfully! Admin will review it.');
    }
}