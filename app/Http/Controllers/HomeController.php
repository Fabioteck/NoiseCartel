<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\News;
use App\Models\StaticPage;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestNews = News::published()->latest('published_at')->take(3)->get();
        $artists = Artist::take(4)->get();
        $progettoPage = StaticPage::where('key', 'progetto')->first();
        $currentEvent = Event::where('is_active', true)->orderBy('date', 'asc')->first();

        return view('home', compact('latestNews', 'artists', 'progettoPage', 'currentEvent'));
    }
}
