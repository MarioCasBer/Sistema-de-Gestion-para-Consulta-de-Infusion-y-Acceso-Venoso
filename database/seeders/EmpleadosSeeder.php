<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpleadosSeeder extends Seeder {

    /**
     * Run the database seeds.
     */
    public function run(): void {
        $file = database_path('seeders/empleados.csv');

        if (($handle = fopen($file, 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');

            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                $row = array_combine($header, $data);

                DB::table('empleados')->insert([
                    /* 'id_emple' => $row['id_emple'], */
                    'nombre' => $row['nombre'],
                    'apellidos' => $row['apellidos'],
                    'rol' => $row['rol'],
                    'servicio' => $row['servicio'],
                    'telefono' => $row['telefono'],
                    'email' => $row['email'],
                    'login' => $row['login'],
                    'password' => $row['password'],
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
