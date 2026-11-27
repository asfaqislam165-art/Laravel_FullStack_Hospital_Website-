<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'designation'  => 'nullable|string|max:255',
            'rating'       => 'required|integer|min:1|max:5',
            'comment'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['patient_name', 'designation', 'rating', 'comment']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('img/reviews'), $imageName);
            $data['image'] = 'img/reviews/' . $imageName;
        }

        Review::create($data);

        return redirect()->route('admin.reviews.index')->with('status', 'Review Added Successfully!');
    }

    public function edit($id)
    {
        $review = Review::findOrFail($id);
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $request->validate([
            'patient_name' => 'required|string|max:255',
            'designation'  => 'nullable|string|max:255',
            'rating'       => 'required|integer|min:1|max:5',
            'comment'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['patient_name', 'designation', 'rating', 'comment']);

        if ($request->hasFile('image')) {
            if ($review->image && File::exists(public_path($review->image))) {
                File::delete(public_path($review->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('img/reviews'), $imageName);
            $data['image'] = 'img/reviews/' . $imageName;
        }

        $review->update($data);

        return redirect()->route('admin.reviews.index')->with('status', 'Review Updated Successfully!');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->image && File::exists(public_path($review->image))) {
            File::delete(public_path($review->image));
        }

        $review->delete();

        return redirect()->route('admin.reviews.index')->with('status', 'Review Deleted Successfully!');
    }
}