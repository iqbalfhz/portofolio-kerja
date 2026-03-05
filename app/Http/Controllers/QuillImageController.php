<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuillImageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $data['image']->store('blog/inline-images', 'public');

        return response()->json([
            'url' => asset('storage/'.$path),
        ]);
    }
}
