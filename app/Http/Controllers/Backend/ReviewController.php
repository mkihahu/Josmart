<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::all();
        return view('backend.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('backend.reviews.create');
    }

    public function store(Request $request)
    {
        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/reviews/images'), $imageName);
        } else {
            $imageName = null;
        }
        // Handle Avatar Uploads Here
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time().'_'.$avatar->getClientOriginalName();
            $avatar->move(public_path('uploads/reviews/avatars'), $avatarName);
        } else {
            $avatarName = null;
        }
        Review::create([
            'reviewer_name' => $request->input('reviewer_name'),
            'designation' => $request->input('designation'),
            'content' => $request->input('content'),
            'image' => $imageName,
            'avatar' => $avatarName,
        ]);

        $notification = array(
                'message' => 'Review created successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('reviews.index')->with($notification);
    }

    public function edit($id)
    {
        $review = Review::findOrFail($id);
        return view('backend.reviews.edit', compact('review'));
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $imagePath = public_path('uploads/reviews/images/' . $review->image);
        $avatarPath = public_path('uploads/reviews/avatars/' . $review->avatar);

        // Handle Image Uploads Here
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/reviews/images'), $imageName);
            $review->image = $imageName;
            if (file_exists($imagePath) && $review->image) {
                unlink($imagePath);
            }
        }

        // Handle Avatar Uploads Here
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time().'_'.$avatar->getClientOriginalName();
            $avatar->move(public_path('uploads/reviews/avatars'), $avatarName);
            $review->avatar = $avatarName;
            if (file_exists($avatarPath) && $review->avatar) {
                unlink($avatarPath);
            }
        }

        $review->reviewer_name = $request->input('reviewer_name');
        $review->designation = $request->input('designation');
        $review->content = $request->input('content');
        $review->save();

        $notification = array(
                'message' => 'Review updated successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('reviews.index')->with($notification);
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $imagePath = public_path('uploads/reviews/images/' . $review->image);
        $avatarPath = public_path('uploads/reviews/avatars/' . $review->avatar);
        if (file_exists($imagePath) && $review->image) {
            unlink($imagePath);
        }
        if (file_exists($avatarPath) && $review->avatar) {
            unlink($avatarPath);
        }
        $review->delete();

        $notification = array(
                'message' => 'Review deleted successfully.',
                'alert-type' => 'success'
            );

        return redirect()->route('reviews.index')->with($notification);
    }
}
