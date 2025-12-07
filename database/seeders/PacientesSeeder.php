<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PacientesSeeder extends Seeder {

    /**
     * Run the database seeds.
     */
    public function run(): void {
        $file = database_path('seeders/pacientes.csv');

        if (($handle = fopen($file, 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');

            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                $row = array_combine($header, $data);

                DB::table('pacientes')->insert([
                    'nhc' => $row['nhc'],
                    'nombre' => $row['nombre'],
                    'apellidos' => $row['apellidos'],
                    'dni' => $row['dni'],
                    'fecha_nac' => $row['fecha_nac'],
                    'direccion' => $row['direccion'],
                    'telefono1' => $row['telefono1'],
                    'telefono2' => $row['telefono2'],
                    'cama' => $row['cama'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            fclose($handle);
        } else {
            // Mensaje de error si no se pudo abrir el CSV
            $this->command->error("No se pudo abrir el archivo CSV: {$file}");
        }
    }
}
