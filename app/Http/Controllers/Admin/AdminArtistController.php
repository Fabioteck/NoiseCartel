<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::latest()->paginate(10);
        return view('admin.artists.index', compact('artists'));
    }

    public function create()
    {
        return view('admin.artists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'required|string',
            'image' => 'nullable',
            'soundcloud' => 'nullable|url|max:255',
            'spotify' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('artists', 'public');
            $imagePath = 'storage/' . $path;
        } elseif ($request->filled('image')) {
            $imagePath = $request->input('image');
        }

        $socialLinks = array_filter([
            'soundcloud' => $validated['soundcloud'] ?? null,
            'spotify' => $validated['spotify'] ?? null,
            'youtube' => $validated['youtube'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'facebook' => $validated['facebook'] ?? null,
        ]);

        Artist::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'role' => $validated['role'],
            'bio' => $validated['bio'],
            'image' => $imagePath,
            'social_links' => !empty($socialLinks) ? $socialLinks : null,
        ]);

        return redirect()->route('admin.artists.index')->with('success', 'Artista creato con successo.');
    }

    public function edit(Artist $artist)
    {
        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'required|string',
            'image' => 'nullable',
            'soundcloud' => 'nullable|url|max:255',
            'spotify' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
        ]);

        $imagePath = $artist->image;
        if ($request->hasFile('image')) {
            if ($artist->image && !Str::startsWith($artist->image, ['http://', 'https://', 'img/'])) {
                Storage::disk('public')->delete(str_replace('storage/', '', $artist->image));
            }
            $path = $request->file('image')->store('artists', 'public');
            $imagePath = 'storage/' . $path;
        } elseif ($request->filled('image')) {
            $imagePath = $request->input('image');
        }

        $socialLinks = array_filter([
            'soundcloud' => $validated['soundcloud'] ?? null,
            'spotify' => $validated['spotify'] ?? null,
            'youtube' => $validated['youtube'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'facebook' => $validated['facebook'] ?? null,
        ]);

        $artist->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'role' => $validated['role'],
            'bio' => $validated['bio'],
            'image' => $imagePath,
            'social_links' => !empty($socialLinks) ? $socialLinks : null,
        ]);

        return redirect()->route('admin.artists.index')->with('success', 'Artista aggiornato con successo.');
    }

    public function destroy(Artist $artist)
    {
        if ($artist->image && !Str::startsWith($artist->image, ['http://', 'https://', 'img/'])) {
            Storage::disk('public')->delete(str_replace('storage/', '', $artist->image));
        }
        $artist->delete();
        return redirect()->route('admin.artists.index')->with('success', 'Artista eliminato con successo.');
    }
}
