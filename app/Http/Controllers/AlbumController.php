<?php

namespace App\Http\Controllers;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index() {
        $albums = Auth::user()->albums()->latest()->get();
        return view('albums.index', compact('albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480' // Validation for cover
        ]);

        $data = $request->only('title', 'description');

        // Handle image upload
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('album_covers', 'public');
        }

        Auth::user()->albums()->create($data);
        return back()->with('success', 'Album created successfully!');
    }

    public function show(Album $album) {
        if ($album->user_id !== Auth::id()) abort(403);
        $tracks = $album->tracks()->latest()->get();
        return view('albums.show', compact('album', 'tracks'));
    }

    public function update(Request $request, Album $album)
    {
        if ($album->user_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480'
        ]);

        $album->title = $request->title;
        $album->description = $request->description;

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image) Storage::disk('public')->delete($album->cover_image);
            $album->cover_image = $request->file('cover_image')->store('album_covers', 'public');
        }

        $album->save();
        return back()->with('success', 'Album updated!');
    }

    public function destroy(Album $album)
    {
        if ($album->user_id !== Auth::id()) abort(403);

        if ($album->cover_image) Storage::disk('public')->delete($album->cover_image);

        // Also delete all associated track files
        foreach($album->tracks as $track) {
            Storage::disk('public')->delete($track->file_path);
            if ($track->cover_image) Storage::disk('public')->delete($track->cover_image);
        }

        $album->delete();
        return redirect()->route('albums.index')->with('success', 'Album deleted!');
    }
}
