<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $doctorCount = Doctor::count();
        $facilityCount = Facility::count();
        $appointmentCount = Appointment::count();
        $userCount = User::where('usertype', 'user')->count();
        $reviewCount = Review::count();

        $recentAppointments = Appointment::with(['user', 'doctor'])->latest()->take(5)->get();

        $chartMonths = [];
        $chartAppointmentCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartMonths[] = $month->format('M Y');
            $chartAppointmentCounts[] = Appointment::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        $statusBreakdown = [
            'approved'  => Appointment::where('status', 'Approved')->count(),
            'pending'   => Appointment::where('status', 'Pending')->count(),
            'cancelled' => Appointment::where('status', 'Cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'doctorCount',
            'facilityCount',
            'appointmentCount',
            'userCount',
            'reviewCount',
            'recentAppointments',
            'chartMonths',
            'chartAppointmentCounts',
            'statusBreakdown'
        ));
    }

    // Shudhu ekti matro patients method thakbe
    public function patients()
    {
        $patients = User::where('usertype', 'user')->latest()->get();
        return view('admin.patients.index', compact('patients'));
    }

    public function deletePatient($id)
{
    $patient = User::where('usertype', 'user')->findOrFail($id);
    $patient->delete();

    return redirect()->route('admin.patients.index')->with('status', 'Patient deleted successfully!');
}
}