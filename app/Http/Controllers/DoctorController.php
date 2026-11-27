<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::latest()->get();
        return view('admin.doctors', compact('doctors'));
    }

    public function create()
    {
        return view('admin.add-doctor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string',
            'available_days' => 'nullable|string|max:255', // Added
            'visiting_hours' => 'nullable|string|max:255', // Added
            'consultation_fee' => 'nullable|numeric|min:0', // Added
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $doctor = new Doctor();
        $doctor->name = $request->name;
        $doctor->specialization = $request->specialization;
        $doctor->phone = $request->phone;
        $doctor->email = $request->email;
        $doctor->bio = $request->bio;
        
        // Timing & Fee assignment
        $doctor->available_days = $request->available_days;
        $doctor->visiting_hours = $request->visiting_hours;
        $doctor->consultation_fee = $request->consultation_fee ?? 0;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img'), $imagename);
            $doctor->image = $imagename;
        }

        $doctor->save();

        return redirect()->route('admin.doctors.index')->with('status', 'Doctor added successfully!');
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.update-doctor', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string',
            'available_days' => 'nullable|string|max:255', // Added
            'visiting_hours' => 'nullable|string|max:255', // Added
            'consultation_fee' => 'nullable|numeric|min:0', // Added
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->name = $request->name;
        $doctor->specialization = $request->specialization;
        $doctor->phone = $request->phone;
        $doctor->email = $request->email;
        $doctor->bio = $request->bio;

        // Timing & Fee update assignment
        $doctor->available_days = $request->available_days;
        $doctor->visiting_hours = $request->visiting_hours;
        $doctor->consultation_fee = $request->consultation_fee ?? 0;

        if ($request->hasFile('image')) {
            if ($doctor->image && File::exists(public_path('img/' . $doctor->image))) {
                File::delete(public_path('img/' . $doctor->image));
            }
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img'), $imagename);
            $doctor->image = $imagename;
        }

        $doctor->save();

        return redirect()->route('admin.doctors.index')->with('status', 'Doctor updated successfully!');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        if ($doctor->image && File::exists(public_path('img/' . $doctor->image))) {
            File::delete(public_path('img/' . $doctor->image));
        }
        $doctor->delete();

        return redirect()->route('admin.doctors.index')->with('status', 'Doctor deleted successfully!');
    }
}