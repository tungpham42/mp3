<?php

namespace App\Http\Controllers;
use App\Models\Track;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TrackController extends Controller
{
    public function index()
    {
        // Fetch latest 3 albums to feature on the homepage
        $albums = Album::with('tracks')->latest()->take(3)->get();

        // Fetch all tracks with their associated user and album (for the cover image fallback)
        $tracks = Track::with(['user', 'album'])->latest()->get();

        return view('home', compact('tracks', 'albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'album_id' => 'required|exists:albums,id',
            'audio_file' => 'required|file|mimes:mp3,wav,m4a,ogg,aac|max:51200',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480' // Validation for cover
        ]);

        if ($request->hasFile('audio_file')) {
            $audioPath = $request->file('audio_file')->store('tracks', 'public');
            $coverPath = null;

            // Handle image upload
            if ($request->hasFile('cover_image')) {
                $coverPath = $request->file('cover_image')->store('track_covers', 'public');
            }

            Track::create([
                'user_id' => Auth::id(),
                'album_id' => $request->album_id,
                'title' => $request->title,
                'artist' => $request->artist,
                'file_path' => $audioPath,
                'cover_image' => $coverPath,
            ]);

            return back()->with('success', 'Track uploaded successfully!');
        }

        return back()->withErrors(['audio_file' => 'Failed to upload file.']);
    }

    public function update(Request $request, Track $track)
    {
        if ($track->user_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a,ogg,aac|max:51200',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480'
        ]);

        $track->title = $request->title;
        $track->artist = $request->artist;

        if ($request->hasFile('audio_file')) {
            Storage::disk('public')->delete($track->file_path);
            $track->file_path = $request->file('audio_file')->store('tracks', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($track->cover_image) Storage::disk('public')->delete($track->cover_image);
            $track->cover_image = $request->file('cover_image')->store('track_covers', 'public');
        }

        $track->save();
        return back()->with('success', 'Track updated!');
    }

    public function destroy(Track $track)
    {
        if ($track->user_id !== Auth::id()) abort(403);

        Storage::disk('public')->delete($track->file_path);
        if ($track->cover_image) Storage::disk('public')->delete($track->cover_image);

        $track->delete();
        return back()->with('success', 'Track removed!');
    }
}
