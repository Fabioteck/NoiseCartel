<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaticPage;
use App\Models\Artist;
use App\Models\News;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF;');
        News::truncate();
        Artist::truncate();
        StaticPage::truncate();
        User::truncate();
        Event::truncate();
        DB::statement('PRAGMA foreign_keys = ON;');

        // Utente Amministratore
        User::updateOrCreate(
            ['email' => 'admin@noisecartel.it'],
            [
                'name' => 'Admin Noise Cartel',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Evento Principale Prevendita (Area 51 Vimercate - 21 Novembre)
        Event::create([
            'title' => 'NOISE CARTEL - TEKNO NIGHT',
            'city' => 'Vimercate',
            'location' => 'Area 51',
            'date' => '2026-11-21 22:00:00',
            'price_cents' => 1500, // €15.00
            'tickets_limit' => 300,
            'is_active' => true,
            'manager_name' => 'Mattia Doge',
            'manager_email' => 'ghidinimattia548@gmail.com',
            'manager_phone' => '3791709578',
            'manager_whatsapp' => '3791709578',
            'manager_instagram' => '@DOGE.J96',
            'manager_qr_path' => 'img/logo.png',
        ]);

        // Pagine Statiche
        StaticPage::updateOrCreate(
            ['key' => 'progetto'],
            [
                'title' => 'IL PROGETTO NOISE CARTEL',
                'content' => 'NOISE CARTEL IS AN EXPERIMENTAL FORMAT BORN FROM THE COLLABORATION OF OLD-SCHOOL UNDERGROUND ARTISTS. POWERED AND SUPPORTED BY TECHNOLOGIC (TNL) — THE HISTORIC RECORD LABEL CAPTAINED BY FABIOTEK, KOSMO, NICK 23, AND THE SOUND MINDS OF THE UNDERGROUND SCENE. OUR MISSION IS TO PROPAGATE RAW TEKNO CULTURE ACROSS ITALY AND EUROPE THROUGH ITINERANT EVENTS. THE JOURNEY STARTS ON NOVEMBER 21 AT AREA 51 IN VIMERCATE, BUT THE SOUND HAS NO BORDERS. EVERY DAY, EVERY TRACK, EVERY SET IS PURE TEKNO.',
            ]
        );

        StaticPage::updateOrCreate(
            ['key' => 'contatti'],
            [
                'title' => 'CONTACTS & BOOKING',
                'content' => 'Per booking, collaborazioni sound system e informazioni sui nostri raduni clandestini, contattaci via email o sui nostri canali social ufficiali.',
            ]
        );

        // 8 Artisti Ufficiali di NOISE CARTEL
        Artist::updateOrCreate(
            ['slug' => 'gotek'],
            [
                'name' => 'GOTEK',
                'role' => 'Founder & Captain / Live Performer',
                'bio' => "Pioniere della scena free tekno europea e fondatore di Tek No Logique (TNL). Live set analogici intransigenti e frequenze devastanti.",
                'image' => 'img/logo.jpg',
                'social_links' => [
                    'soundcloud' => 'https://soundcloud.com'
                ]
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'kosmo'],
            [
                'name' => 'KOSMO',
                'role' => 'DJ / Producer',
                'bio' => "Storico artista underground della scena tekno italiana, pioniere di sonorità mentali e frequenze estreme. Membro chiave di Technologic (TNL) e del cartello.",
                'image' => 'storage/uploads/1792860806_kosmo.jpg',
                'social_links' => [
                    'soundcloud' => 'https://soundcloud.com'
                ]
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'fabiotek'],
            [
                'name' => 'FABIOTEK',
                'role' => 'DJ / Producer / Live Performer',
                'bio' => "DJ, producer e live performer con un background da polistrumentista. Attivo dal 1995, fonde istinto analogico e rigore tecnico nei suoi live-set utilizzando hardware puro. Founder & Captain di Technologic (TNL).",
                'image' => 'img/fabiotek.jpg',
                'social_links' => [
                    'soundcloud' => 'https://soundcloud.com',
                    'instagram' => 'https://instagram.com'
                ]
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'skarcore'],
            [
                'name' => 'SKARCORE',
                'role' => 'Underground Bench / Producer',
                'bio' => "Architect of sound system bench engineering and hard underground frequencies. Intransigent hardcore tekno attitudes.",
                'image' => 'img/logo.jpg',
                'social_links' => null
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'charlie'],
            [
                'name' => 'CHARLIE',
                'role' => 'DJ / Producer',
                'bio' => "Selettore e producer di stampo puramente analogico. Bassi profondi, ritmiche implacabili e attitudine intransigente.",
                'image' => 'img/logo.jpg',
                'social_links' => null
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'rinascitek'],
            [
                'name' => 'RINASCITEK',
                'role' => 'DJ / Producer',
                'bio' => "DJ e producer nel collettivo. Attivo nel mixaggio dal 2013, nel 2023 ha iniziato a produrre tracce focalizzandosi sulla Tekno Tribe, caratterizzata da un'energia travolgente.",
                'image' => 'img/rinascitek.jpg',
                'social_links' => null
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'elam23'],
            [
                'name' => 'ELAM 23',
                'role' => '100% Analog Hardware Live',
                'bio' => "Acid lines implacabili e distorsioni calibrate per sound system pesanti. Parte integrante del nucleo creativo e QWERTY crew guest.",
                'image' => 'img/logo.jpg',
                'social_links' => null
            ]
        );

        Artist::updateOrCreate(
            ['slug' => 'wildndrw'],
            [
                'name' => 'WILDNDRW',
                'role' => 'DJ / Producer',
                'bio' => "Forza motrice dietro i mixer del cartello, esplora le sfumature più oscure e ipnotiche della tekno underground.",
                'image' => 'img/logo.jpg',
                'social_links' => null
            ]
        );

        // News Ufficiali (Area 51 Vimercate)
        News::updateOrCreate(
            ['slug' => 'noise-cartel-area-51-vimercate'],
            [
                'title' => 'NOISE CARTEL & AREA 51 VIMERCATE',
                'excerpt' => 'SABATO 21 NOVEMBRE • IL DEBUTTO UFFICIALE',
                'content' => "Il primo capitolo di NOISE CARTEL prende vita il 21 Novembre all'Area 51 di Vimercate. Un evento che unisce le menti storiche della scena underground italiana sotto il vessillo di Technologic (TNL). 150+ BPM, sound system di potenza inaudita e attitudine senza compromessi.",
                'image' => 'img/news-launch.jpg',
                'published_at' => now()
            ]
        );
    }
}
