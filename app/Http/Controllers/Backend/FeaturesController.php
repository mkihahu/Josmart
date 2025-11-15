<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;

class FeaturesController extends Controller
{
    public function featuresIndex()
    {
        $features = Feature::all();
        return view('backend.features.index', compact('features'));
    }

    public function featuresCreate()
    {
        return view('backend.features.create');
    }

    public function featuresStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/feature/images'), $imageName);
        } else {
            $imageName = null;
        }

        Feature::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'image' => $imageName,
        ]);

        $notification = array(
                'message' => 'Slider created successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('features.index')->with($notification);
    }

    public function featuresEdit($id)
    {
        $feature = Feature::findOrFail($id);
        return view('backend.features.edit', compact('feature'));
    }

    public function featuresUpdate(Request $request, $id)
    {
        $feature = Feature::findOrFail($id);
        $imagePath = public_path('uploads/feature/images/').$feature->image;
        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            if (file_exists($imagePath) && $feature->image) {
                unlink($imagePath);
            }
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/feature/images'), $imageName);
        } else {
            $imageName = $feature->image;
        }
        $feature->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'image' => $imageName,
        ]);

        $notification = array(
                'message' => 'Feature updated successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('features.index')->with($notification);
    }

    public function featuresDestroy($id)
    {
        $feature = Feature::findOrFail($id);
        $imagePath = public_path('uploads/feature/images/').$feature->image;
        if (file_exists($imagePath) && $feature->image) {
            unlink($imagePath);
        }
        $feature->delete();

        $notification = array(
                'message' => 'Feature deleted successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('features.index')->with($notification);
    }
}
