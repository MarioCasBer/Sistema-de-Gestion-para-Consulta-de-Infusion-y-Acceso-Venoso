<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class IntervencionesSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $file = database_path('seeders/intervenciones.csv');
        
        if (($handle = fopen($file, 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');

            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $data = array_combine($header, $row);

                DB::table('intervenciones')->insert([
                    'peticion_id' => $data['peticion_id'],
                    'responsable_id' => $data['responsable_id'], 
                    'prestacion' => $data['prestacion'],
                    'informe' => $data['informe'],
                    'fecha_intervencion' => $data['fecha_intervencion'],
                    'hora_intervencion' => $data['hora_intervencion'],
                    'requiere_cura' => $data['requiere_cura'] ?? 0, //Booleano, por defecto 0
                    'proxima_revision' => $data['proxima_revision'] ?? null
                ]);
            }

            fclose($handle);
        } else {
            $this->command->error("No se pudo abrir el archivo CSV: {$file}");
        }
    }
}
