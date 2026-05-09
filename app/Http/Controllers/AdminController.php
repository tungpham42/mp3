<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Track;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_albums' => Album::count(),
            'total_tracks' => Track::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentTracks = Track::with(['user', 'album'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentTracks'));
    }

    public function users()
    {
        // Fetch all users, newest first
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function albums()
    {
        // Fetch all albums with their owner and track count
        $albums = Album::with('user')->withCount('tracks')->latest()->get();
        return view('admin.albums.index', compact('albums'));
    }

    public function tracks()
    {
        // Fetch all tracks with their uploader and associated album
        $tracks = Track::with(['user', 'album'])->latest()->get();

        // Fetch all albums to populate the 'Select Album' dropdown in the Create Modal
        $albums = Album::with('user')->latest()->get();

        return view('admin.tracks.index', compact('tracks', 'albums'));
    }

    public function storeTrack(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'album_id' => 'required|exists:albums,id',
            'audio_file' => 'required|file|mimes:mp3,wav,m4a,ogg,aac|max:51200',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480'
        ]);

        $audioPath = $request->file('audio_file')->store('tracks', 'public');
        $coverPath = null;

        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('track_covers', 'public');
        }

        // Automatically assign the track to the user who owns the selected album
        $album = Album::findOrFail($request->album_id);

        Track::create([
            'user_id' => $album->user_id,
            'album_id' => $album->id,
            'title' => $request->title,
            'artist' => $request->artist,
            'file_path' => $audioPath,
            'cover_image' => $coverPath,
        ]);

        return back()->with('success', 'Track uploaded and assigned successfully!');
    }

    public function updateTrack(Request $request, Track $track)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'album_id' => 'required|exists:albums,id',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a,ogg,aac|max:51200',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480'
        ]);

        $track->title = $request->title;
        $track->artist = $request->artist;

        // Automatically update the track's album, and reassign ownership to the new album's owner
        $newAlbum = Album::findOrFail($request->album_id);
        $track->album_id = $newAlbum->id;
        $track->user_id = $newAlbum->user_id;

        if ($request->hasFile('audio_file')) {
            Storage::disk('public')->delete($track->file_path);
            $track->file_path = $request->file('audio_file')->store('tracks', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($track->cover_image) Storage::disk('public')->delete($track->cover_image);
            $track->cover_image = $request->file('cover_image')->store('track_covers', 'public');
        }

        $track->save();
        return back()->with('success', 'Track updated successfully!');
    }

    public function destroyTrack(Track $track)
    {
        // Clean up physical files before deleting the record
        Storage::disk('public')->delete($track->file_path);
        if ($track->cover_image) {
            Storage::disk('public')->delete($track->cover_image);
        }

        $track->delete();
        return back()->with('success', 'Track has been permanently deleted.');
    }

    public function storeAlbum(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480'
        ]);

        $data = $request->only('title', 'description');

        // Assign album creation to the current Admin making it
        $data['user_id'] = Auth::id();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('album_covers', 'public');
        }

        Album::create($data);
        return back()->with('success', 'Album created successfully!');
    }

    public function updateAlbum(Request $request, Album $album)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480'
        ]);

        $album->title = $request->title;
        $album->description = $request->description;

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image) Storage::disk('public')->delete($album->cover_image);
            $album->cover_image = $request->file('cover_image')->store('album_covers', 'public');
        }

        $album->save();
        return back()->with('success', 'Album updated successfully!');
    }

    public function destroyAlbum(Album $album)
    {
        if ($album->cover_image) Storage::disk('public')->delete($album->cover_image);

        // Delete all associated tracks and their files
        foreach($album->tracks as $track) {
            Storage::disk('public')->delete($track->file_path);
            if ($track->cover_image) Storage::disk('public')->delete($track->cover_image);
        }

        $album->delete();
        return back()->with('success', 'Album and all associated tracks have been deleted!');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin'),
        ]);

        return back()->with('success', 'User has been created successfully!');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Prevent an admin from accidentally revoking their own admin status
        if (Auth::id() !== $user->id) {
            $user->is_admin = $request->has('is_admin');
        }

        $user->save();

        return back()->with('success', 'User details updated successfully!');
    }

    public function destroyUser(User $user)
    {
        // Self-preservation check
        if (Auth::id() === $user->id) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        // 1. Manually clean up all physical files associated with their tracks
        foreach ($user->tracks as $track) {
            Storage::disk('public')->delete($track->file_path);
            if ($track->cover_image) {
                Storage::disk('public')->delete($track->cover_image);
            }
        }

        // 2. Manually clean up physical files associated with their albums
        foreach ($user->albums as $album) {
            if ($album->cover_image) {
                Storage::disk('public')->delete($album->cover_image);
            }
        }

        // 3. Delete the user (the database cascade will handle the row deletion in tracks/albums)
        $user->delete();

        return back()->with('success', 'User and all associated content have been permanently deleted.');
    }
}
