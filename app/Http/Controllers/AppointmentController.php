<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Admin View: All appointments
    public function index()
    {
        $appointments = Appointment::with('doctor')->latest()->get();
        return view('admin.appointments', compact('appointments'));
    }

    // Admin Status Update (Approve/Cancel/Pending)
    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return redirect()->back()->with('status', 'Appointment status updated successfully!');
    }

    // Delete Appointment
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->back()->with('status', 'Appointment deleted successfully!');
    }
}