<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeederExplicita extends Seeder {

    /**
     * Run the database seeds.
     */
    public function run(): void {
        // Ruta del archivo CSV
        $file = database_path('seeders/archivo.csv');

        // Abre el CSV en modo lectura
        if (($handle = fopen($file, 'r')) !== false) {
            // Lee la primera fila como encabezados
            $header = fgetcsv($handle, 0, ',');

            // Recorre cada fila del CSV
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                // Combina encabezados con valores
                $data = array_combine($header, $row);

                // Inserta los campos de forma explícita
                DB::table('tabla')->insert([
                    'nombre' => $data['nombre'],
                    'apellidos' => $data['apellidos'],
                    'telefono' => $data['telefono'],
                    'email' => $data['email'],
                    'password' => bcrypt($data['password']), // Ejemplo de transformación
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Cierra el archivo CSV
            fclose($handle);
        } else {
            // Mensaje de error si no se pudo abrir el CSV
            $this->command->error("No se pudo abrir el archivo CSV: {$file}");
        }
    }
}
