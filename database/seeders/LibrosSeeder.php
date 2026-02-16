<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibrosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('libros')->insert([
            ['titulo'=>'Cien años de soledad',
             'autor'=>'Gabriel Garcia Marquez',
             'anio_publicacion'=>1967,
             'genero'=>'Realismo Mágico',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'La odisea',
             'autor'=>'Homero',
             'anio_publicacion'=>700,
             'genero'=>'Poema Épico',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El corazón de las tinieblas',
             'autor'=>'Joseph Conrad',
             'anio_publicacion'=>1899,
             'genero'=>'Novela',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El alquimista',
             'autor'=>'Paulo Coelho',
             'anio_publicacion'=>1988,
             'genero'=>'Novela',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El peregrino',
             'autor'=>'Paulo Coelho',
             'anio_publicacion'=>1983,
             'genero'=>'Novela',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'Hábitos atómicos',
             'autor'=>'James Clear',
             'anio_publicacion'=>2018,
             'genero'=>'Crecimiento Personal',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El plan maestro',
             'autor'=>'Javier Sierra',
             'anio_publicacion'=>2025,
             'genero'=>'Novela Contemporania',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'Atocontrol',
             'autor'=>'Kelly McGonigal',
             'anio_publicacion'=>2012,
             'genero'=>'Psicología',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'Piensa claro',
             'autor'=>'Kiko Llaneras',
             'anio_publicacion'=>2022,
             'genero'=>'Ensayo',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El Libro Negro del Programador',
             'autor'=>'Rafael Gómez Blanes',
             'anio_publicacion'=>2014,
             'genero'=>'No ficción',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El juego de Ender',
             'autor'=>'Orson Scott Card',
             'anio_publicacion'=>1985,
             'genero'=>'Ciencia ficción',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'Hijos del tiempo',
             'autor'=>'Ana Colchero',
             'anio_publicacion'=>2012,
             'genero'=>'Ciencia ficción',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'El Señor de los Anillos',
             'autor'=>'Tolkien',
             'anio_publicacion'=>1954,
             'genero'=>'Fantasia',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'Cazadores de Sombras',
             'autor'=>'Cassandra Clare',
             'anio_publicacion'=>2007,
             'genero'=>'Fantasia',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()],

            ['titulo'=>'Si lo crees, lo creas',
             'autor'=>'Brian Tracy',
             'anio_publicacion'=>2021,
             'genero'=>'Desarrollo personal',
             'disponibilidad'=>true,
             'created_at' => now(),
             'updated_at' => now()]
        ]);
    }
}
