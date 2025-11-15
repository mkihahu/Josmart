<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Title;
use Illuminate\Http\Request;

use function Laravel\Prompts\error;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        return view('backend.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('backend.sliders.create');
    }

    public function store(Request $request)
    {
        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/slider/images'), $imageName);
        } else {
            $imageName = null;
        }
        Slider::create([
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'description' => $request->input('description'),
            'image' => $imageName,
        ]);

        $notification = array(
                'message' => 'Slider created successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('sliders.index')->with($notification);
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('backend.sliders.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);
        $imagePath = public_path('uploads/slider/images/').$slider->image;
        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            if (file_exists($imagePath) && $slider->image) {
                unlink($imagePath);
            }
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/slider/images'), $imageName);
        } else {
            $imageName = $slider->image;
        }
        $slider->update([
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'description' => $request->input('description'),
            'image' => $imageName,
        ]);

        $notification = array(
                'message' => 'Slider updated successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('sliders.index')->with($notification);
    }

    public function editSlider(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        if ($request->has('title')) {
            $slider->title = $request->title;
            $slider->save();
            return response()->json(['success'=> true]);
        } elseif ($request->has('subtitle')) {
            $slider->subtitle = $request->subtitle;
            $slider->save();
            return response()->json(['success'=> true]);
        } elseif ($request->has('description')) {
            $slider->description = $request->description;
            $slider->save();
            return response()->json(['success'=> true]);
        } else {
            return response()->json(['error'=> error('No valid field provided.')]);
        }
    }

    public function editServices(Request $request, $id)
    {
        $title = Title::findOrFail($id);

        if ($request->has('services')) {
            $title->services = $request->services;
            $title->save();
            return response()->json(['success'=> true]);
        } else {
            return response()->json(['error'=> error('No valid field provided.')]);
        }
    }

    public function editFeatures(Request $request, $id)
    {
        $title = Title::findOrFail($id);

        if ($request->has('features')) {
            $title->features = $request->features;
            $title->save();
            return response()->json(['success'=> true]);
        } else {
            return response()->json(['error'=> error('No valid field provided.')]);
        }
    }

    public function editTesimonials(Request $request, $id)
    {
        $title = Title::findOrFail($id);

        if ($request->has('testimonials')) {
            $title->testimonials = $request->testimonials;
            $title->save();
            return response()->json(['success'=> true]);
        } else {
            return response()->json(['error'=> error('No valid field provided.')]);
        }
    }

    public function destroy($id)
    {
        // Delete the slider here
        $slider = Slider::findOrFail($id);
        $imagePath = public_path('uploads/slider/images/').$slider->image;
        if (file_exists($imagePath) && $slider->image) {
            unlink($imagePath);
        }
        $slider->delete();

        $notification = array(
                'message' => 'Slider deleted successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('sliders.index')->with($notification);
    }
}
