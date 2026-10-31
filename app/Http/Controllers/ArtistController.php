<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        $artistSlugs = ['gotek', 'kosmo', 'fabiotek', 'skarcore', 'charlie', 'rinascitek', 'elam23', 'wildndrw'];
        $artists = Artist::whereIn('slug', $artistSlugs)->get()->sortBy(function($artist) use ($artistSlugs) {
            return array_search($artist->slug, $artistSlugs);
        })->values();
        return view('artists.index', compact('artists'));
    }

    public function show(Artist $artist)
    {
        return view('artists.show', compact('artist'));
    }
}
