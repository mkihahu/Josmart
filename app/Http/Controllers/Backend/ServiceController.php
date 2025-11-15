<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceController extends Controller
{
    public function servicesCategory()
    {
        $categories = ServiceCategory::all();
        return view('backend.services.category.index', compact('categories'));
    }

    public function servicesCategoryStore(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        ServiceCategory::create([
            'category_name' => $request->category_name,
            'category_slug' => strtolower(str_replace(' ', '-', $request->category_name)),
        ]);

        $notification = array(
            'message' => 'Service Category Created Successfully',
            'alert-type' => 'success'
        );;
        return redirect()->route('services.category')->with($notification);
    }

    public function servicesCategoryUpdate(Request $request, $id)
    {
        $category = ServiceCategory::findOrFail($id);
        $category->category_name = $request->input('category_name');
        $category->save();

        $notification = array(
            'message' => 'Service Category Updated Successfully',
            'alert-type' => 'success'
        );;
        return redirect()->route('services.category')->with($notification);
    }

    public function servicesCategoryDestroy($id)
    {
        $category = ServiceCategory::findOrFail($id);
        $category->delete();

        $notification = array(
            'message' => 'Service Category Deleted Successfully',
            'alert-type' => 'success'
        );;
        return redirect()->route('services.category')->with($notification);
    }

    public function servicesIndex()
    {
        $services = Service::with('category')->get();
        return view('backend.services.index', compact('services'));
    }

    public function servicesCreate()
    {
        $services = Service::all();
        $categories = ServiceCategory::all();
        return view('backend.services.create', compact('services', 'categories'));
    }

    public function servicesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/services/images'), $imageName);
        } else {
            $imageName = null;
        }
        // Handle Thumbnail Uploads Here
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time().'_'.$thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('uploads/services/thumbnails'), $thumbnailName);
        } else {
            $thumbnailName = null;
        }
        Service::create([
            'name' => $request->input('name'),
            'category_id' => $request->input('category_id'),
            'slug' => strtolower(str_replace(' ', '-', $request->input('name'))),
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'image' => $imageName,
            'thumbnail' => $thumbnailName,
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'is_active' => $request->has('is_active') ? true : false,
        ]);
        $notification = array(
            'message' => 'Service Created Successfully',
            'alert-type' => 'success'
        );;
        return redirect()->route('services.index')->with($notification);
    }

    public function servicesEdit($id)
    {
        $service = Service::findOrFail($id);
        $categories = ServiceCategory::all();
        return view('backend.services.edit', compact('service', 'categories'));
    }

    public function servicesUpdate(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $imagePath = public_path('uploads/services/images/' . $service->image);
        $thumbnailPath = public_path('uploads/services/thumbnails/' . $service->thumbnail);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if (file_exists($imagePath) && $service->image) {
                unlink($imagePath);
            }
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/services/images'), $imageName);
            $service->image = $imageName;
        }
        // Handle Thumbnail Uploads Here
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if (file_exists($thumbnailPath) && $service->thumbnail) {
                unlink($thumbnailPath);
            }
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time().'_'.$thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('uploads/services/thumbnails'), $thumbnailName);
            $service->thumbnail = $thumbnailName;
        }

        $service->name = $request->input('name');
        $service->category_id = $request->input('category_id');
        $service->slug = strtolower(str_replace(' ', '-', $request->input('name')));
        $service->short_description = $request->input('short_description');
        $service->description = $request->input('description');
        $service->seo_title = $request->input('seo_title');
        $service->seo_description = $request->input('seo_description');
        $service->is_active = $request->has('is_active') ? true : false;
        $service->save();

        $notification = array(
            'message' => 'Service Updated Successfully',
            'alert-type' => 'success'
        );;
        return redirect()->route('services.index')->with($notification);
    }

    public function servicesDestroy($id)
    {
        $service = Service::findOrFail($id);
        $imagePath = public_path('uploads/services/images/' . $service->image);
        $thumbnailPath = public_path('uploads/services/thumbnails/' . $service->thumbnail);

        // Delete image if exists
        if (file_exists($imagePath) && $service->image) {
            unlink($imagePath);
        }
        // Delete thumbnail if exists
        if (file_exists($thumbnailPath) && $service->thumbnail) {
            unlink($thumbnailPath);
        }

        $service->delete();

        $notification = array(
            'message' => 'Service Deleted Successfully',
            'alert-type' => 'success'
        );;
        return redirect()->route('services.index')->with($notification);
    }

}
