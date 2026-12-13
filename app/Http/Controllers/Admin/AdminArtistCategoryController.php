<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtistCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminArtistCategoryController extends Controller
{
    public function index()
    {
        $categories = ArtistCategory::withCount("artists")->orderBy("sort_order")->orderBy("id")->get();
        return view("admin.artist-categories.index", compact("categories"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:100|unique:artist_categories,name",
            "sort_order" => "nullable|integer",
        ]);

        ArtistCategory::create([
            "name" => $validated["name"],
            "slug" => Str::slug($validated["name"]),
            "sort_order" => $validated["sort_order"] ?? (ArtistCategory::max("sort_order") + 1),
        ]);

        return back()->with("success", "Categoria creata con successo.");
    }

    public function update(Request $request, ArtistCategory $artistCategory)
    {
        $validated = $request->validate([
            "name" => "required|string|max:100|unique:artist_categories,name," . $artistCategory->id,
            "sort_order" => "nullable|integer",
        ]);

        $artistCategory->update([
            "name" => $validated["name"],
            "slug" => Str::slug($validated["name"]),
            "sort_order" => $validated["sort_order"] ?? $artistCategory->sort_order,
        ]);

        $artistCategory->artists()->update(["role" => $validated["name"]]);

        return back()->with("success", "Categoria aggiornata.");
    }

    public function destroy(ArtistCategory $artistCategory)
    {
        $artistCategory->delete();
        return back()->with("success", "Categoria eliminata.");
    }
}