<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Abonnement;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use App\Models\Streaming;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ThemeSeeder::class);

        $user = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@antigravity.com')],
            [
                'name' => 'Admin par Défaut',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password123')),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
        if ($user->role !== 'admin') {
            $user->role = 'admin';
            $user->save();
        }

        $artist = Artist::firstOrCreate(
            ['nom_artiste' => 'Fally Ipupa'],
            ['biographie' => 'Artiste afropop', 'pays' => 'Congo', 'nb_abonnes' => 50000]
        );

        $album = Album::firstOrCreate(
            ['artist_id' => $artist->id, 'titre' => 'Formule 7'],
            [
                'annee' => 2023,
                'pochette' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=1200&q=80',
                'genre' => 'Afrobeats',
                'status' => 'approved'
            ]
        );

        $track = Track::firstOrCreate(
            ['album_id' => $album->id, 'titre' => 'Eloko Oyo'],
            [
                'duree' => 247,
                'genre' => 'Afrobeats',
                'url_fichier' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'nb_ecoutes' => 120000,
                'date_publication' => '2023-06-01',
                'status' => 'approved'
            ]
        );

        $playlist = Playlist::firstOrCreate(
            ['user_id' => $user->id, 'nom' => 'Afro Vibes'],
            ['description' => 'Playlist chaude', 'est_publique' => true, 'date_creation' => '2026-03-01']
        );

        $playlist->tracks()->syncWithoutDetaching([$track->id]);

        Abonnement::firstOrCreate(
            ['user_id' => $user->id, 'type' => 'Premium'],
            ['prix' => 4.99, 'date_debut' => '2026-04-01', 'date_fin' => '2026-05-01', 'actif' => true]
        );

        Streaming::firstOrCreate(
            ['session_id' => 'sess-xyz-789'],
            [
                'user_id' => $user->id,
                'track_id' => $track->id,
                'qualite' => '320kbps',
                'mode_lecture' => 'En ligne',
                'en_cache' => false,
                'started_at' => now()->subMinutes(12),
            ]
        );
    }
}
