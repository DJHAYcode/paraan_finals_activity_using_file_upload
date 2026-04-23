<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        $photos = Photo::latest()->paginate(8);

        return view('photos.index', compact('photos'));
    }

    public function storeSingle(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $this->uploadImage($request->file('image'));

        return back()->with('success', 'Image uploaded successfully.');
    }

    public function storeMultiple(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        foreach ($request->file('images') as $image) {
            $this->uploadImage($image);
        }

        return back()->with('success', 'Images uploaded successfully.');
    }

    public function destroy(Photo $photo)
    {
        $path = public_path('images/' . $photo->image);

        if (file_exists($path)) {
            unlink($path);
        }

        $photo->delete();

        return back()->with('success', 'Photo deleted successfully.');
    }

    private function uploadImage($image)
    {
        $name = time() . '_' . uniqid() . '.' . $image->extension();

        $image->move(public_path('images'), $name);

        Photo::create([
            'image' => $name
        ]);
    }
}