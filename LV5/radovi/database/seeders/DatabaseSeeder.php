<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Svi imaju lozinku: password
        $this->korisnik('Admin', 'admin@radovi.test', 'admin');
        $nastavnik = $this->korisnik('Ivan Nastavnik', 'nastavnik@radovi.test', 'nastavnik');
        $this->korisnik('Ana Student', 'student@radovi.test', 'student');
        $this->korisnik('Marko Student', 'student2@radovi.test', 'student');

        $radovi = [
            ['Web aplikacija za evidenciju projekata', 'Web application for project tracking', 'Izraditi web aplikaciju u Laravelu.', 'diplomski'],
            ['Mobilna aplikacija za učenje jezika', 'Mobile app for language learning', 'Izraditi mobilnu aplikaciju.', 'preddiplomski'],
            ['Analiza sigurnosti web servisa', 'Web service security analysis', 'Analizirati i testirati sigurnost REST API-ja.', 'diplomski'],
            ['Sustav za preporuke filmova', 'Movie recommendation system', 'Implementirati sustav preporuka.', 'diplomski'],
            ['Igra u MonoGameu', 'A game in MonoGame', 'Izraditi 2D igru.', 'strucni'],
            ['Dashboard za praćenje energije', 'Energy monitoring dashboard', 'Vizualizirati podatke o potrošnji.', 'preddiplomski'],
        ];

        foreach ($radovi as [$hr, $en, $opis, $tip]) {
            $task = new Task([
                'naziv_rada'    => $hr,
                'naziv_rada_en' => $en,
                'zadatak_rada'  => $opis,
                'tip_studija'   => $tip,
            ]);
            $task->user_id = $nastavnik->id;
            $task->save();
        }
    }

    private function korisnik(string $ime, string $email, string $uloga): User
    {
        $u = User::firstOrNew(['email' => $email]);
        $u->name = $ime;
        $u->password = Hash::make('password');
        $u->role = $uloga;
        $u->save();

        return $u;
    }
}