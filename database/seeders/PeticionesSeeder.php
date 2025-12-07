<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeticionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('seeders/peticiones.csv');

        if (($handle = fopen($file, 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');

            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                $row = array_combine($header, $data);

                DB::table('peticiones')->insert([
                    'fecha_pet'        => $row['fecha_pet'],
                    'hora_pet'         => $row['hora_pet'],
                    'paciente_nhc' => $row['paciente_nhc'],
                    'peticionario_id' => $row['peticionario_id'],
                    'tipo_via'     => $row['tipo_via'],
                    'prioridad'    => $row['prioridad'],
                    'estado'       => $row['estado'],
                    'motivo_pet'   => $row['motivo_pet'],
                    'observaciones'=> $row['observaciones'] ?: null,
                    'fecha_agenda'   => $row['fecha_agenda'] ?: null,
                    'hora_agenda'    => $row['hora_agenda'] ?: null,
                    'created_at'   => $row['created_at'],
                    'updated_at'   => $row['updated_at'],
                ]);
            }

            fclose($handle);
        } else {
            // Mensaje de error si no se pudo abrir el CSV
            $this->command->error("No se pudo abrir el archivo CSV: {$file}");
        }
    }
}
