<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stefan = User::where('email', 'stefan@mail.com')->first();
        $miguel = User::where('email','miguel@mail.com')->first();
        $ernesto = User::where('email','ernesto@mail.com')->first();

        //
        Article::create([
            'title' => 'Bicicleta BMX',
            'body' => 'BMX muy chula, con frenos de disco y cuadro de aluminio.',
            'date' => '2025-02-08',
            'user_id' => $stefan->id,
        ]);

        Article::create([
            'title' => 'Ordenador Portátil',
            'body' => 'Portátil gaming de alto rendimiento. Poco uso.',
            'date' => '2025-02-15',
            'user_id' => $stefan->id,
        ]);
        Article::create([
            'title' => 'Monitor 4K',
            'body' => 'Monitor de 27 pulgadas, ideal para diseño gráfico.',
            'date' => '2025-03-01',
            'user_id' => $ernesto->id,
        ]);

        Article::create([
            'title' => 'Patinete Eléctrico',
            'body' => 'Patinete con autonomía de 30km. Perfecto para la ciudad.',
            'date' => '2025-03-05',
            'user_id' => $ernesto->id,
        ]);
        Article::create([
            'title' => 'Clases de Guitarra',
            'body' => 'Ofrezco clases particulares de guitarra acústica y eléctrica.',
            'date' => '2025-02-10',
            'user_id' => $miguel->id,
        ]);

        Article::create([
            'title' => 'Libro de Historia Medieval',
            'body' => 'Edición de coleccionista, perfecto estado.',
            'date' => '2025-02-20',
            'user_id' => $miguel->id,
        ]);
    }
}
