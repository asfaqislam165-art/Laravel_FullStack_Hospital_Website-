<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::latest()->get();
        return view('admin.facilities', compact('facilities'));
    }

    public function create()
    {
        return view('admin.add-facility');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $facility = new Facility();
        $facility->name = $request->name;
        $facility->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img'), $imagename);
            $facility->image = $imagename;
        }

        $facility->save();

        return redirect()->route('admin.facilities.index')->with('status', 'Facility added successfully!');
    }

    public function edit($id)
    {
        $facility = Facility::findOrFail($id);
        return view('admin.update-facility', compact('facility'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $facility = Facility::findOrFail($id);
        $facility->name = $request->name;
        $facility->description = $request->description;

        if ($request->hasFile('image')) {
            if ($facility->image && File::exists(public_path('img/' . $facility->image))) {
                File::delete(public_path('img/' . $facility->image));
            }
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img'), $imagename);
            $facility->image = $imagename;
        }

        $facility->save();

        return redirect()->route('admin.facilities.index')->with('status', 'Facility updated successfully!');
    }

    public function destroy($id)
    {
        $facility = Facility::findOrFail($id);
        if ($facility->image && File::exists(public_path('img/' . $facility->image))) {
            File::delete(public_path('img/' . $facility->image));
        }
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Facility deleted successfully!');
    }
}