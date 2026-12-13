<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\ArtistCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::with("category")->latest()->paginate(10);
        return view("admin.artists.index", compact("artists"));
    }

    public function create()
    {
        $categories = ArtistCategory::orderBy("sort_order")->orderBy("id")->get();
        return view("admin.artists.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "artist_category_id" => "required|exists:artist_categories,id",
            "role" => "nullable|string|max:255",
            "bio" => "required|string",
            "image" => "nullable",
            "soundcloud" => "nullable|url|max:255",
            "spotify" => "nullable|url|max:255",
            "youtube" => "nullable|url|max:255",
            "instagram" => "nullable|url|max:255",
            "facebook" => "nullable|url|max:255",
        ]);

        $category = ArtistCategory::find($validated["artist_category_id"]);

        $imagePath = null;
        if ($request->hasFile("image")) {
            $path = $request->file("image")->store("artists", "public");
            $imagePath = "storage/" . $path;
        } elseif ($request->filled("image")) {
            $imagePath = $request->input("image");
        }

        $socialLinks = array_filter([
            "soundcloud" => $validated["soundcloud"] ?? null,
            "spotify" => $validated["spotify"] ?? null,
            "youtube" => $validated["youtube"] ?? null,
            "instagram" => $validated["instagram"] ?? null,
            "facebook" => $validated["facebook"] ?? null,
        ]);

        Artist::create([
            "name" => $validated["name"],
            "slug" => Str::slug($validated["name"]),
            "artist_category_id" => $category->id,
            "role" => $validated["role"] ?: $category->name,
            "bio" => $validated["bio"],
            "image" => $imagePath,
            "social_links" => !empty($socialLinks) ? $socialLinks : null,
        ]);

        return redirect()->route("admin.artists.index")->with("success", "Artista creato con successo.");
    }

    public function edit(Artist $artist)
    {
        $categories = ArtistCategory::orderBy("sort_order")->orderBy("id")->get();
        return view("admin.artists.edit", compact("artist", "categories"));
    }

    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "artist_category_id" => "required|exists:artist_categories,id",
            "role" => "nullable|string|max:255",
            "bio" => "required|string",
            "image" => "nullable",
            "soundcloud" => "nullable|url|max:255",
            "spotify" => "nullable|url|max:255",
            "youtube" => "nullable|url|max:255",
            "instagram" => "nullable|url|max:255",
            "facebook" => "nullable|url|max:255",
        ]);

        $category = ArtistCategory::find($validated["artist_category_id"]);

        $imagePath = $artist->image;
        if ($request->hasFile("image")) {
            if ($artist->image && !Str::startsWith($artist->image, ["http://", "https://", "img/"])) {
                Storage::disk("public")->delete(str_replace("storage/", "", $artist->image));
            }
            $path = $request->file("image")->store("artists", "public");
            $imagePath = "storage/" . $path;
        } elseif ($request->filled("image")) {
            $imagePath = $request->input("image");
        }

        $socialLinks = array_filter([
            "soundcloud" => $validated["soundcloud"] ?? null,
            "spotify" => $validated["spotify"] ?? null,
            "youtube" => $validated["youtube"] ?? null,
            "instagram" => $validated["instagram"] ?? null,
            "facebook" => $validated["facebook"] ?? null,
        ]);

        $artist->update([
            "name" => $validated["name"],
            "slug" => Str::slug($validated["name"]),
            "artist_category_id" => $category->id,
            "role" => $validated["role"] ?: $category->name,
            "bio" => $validated["bio"],
            "image" => $imagePath,
            "social_links" => !empty($socialLinks) ? $socialLinks : null,
        ]);

        return redirect()->route("admin.artists.index")->with("success", "Artista aggiornato con successo.");
    }

    public function destroy(Artist $artist)
    {
        if ($artist->image && !Str::startsWith($artist->image, ["http://", "https://", "img/"])) {
            Storage::disk("public")->delete(str_replace("storage/", "", $artist->image));
        }
        $artist->delete();
        return redirect()->route("admin.artists.index")->with("success", "Artista eliminato con successo.");
    }
}