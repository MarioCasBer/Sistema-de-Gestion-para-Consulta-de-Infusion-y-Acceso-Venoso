<?php
/*PLANTILLA QUE COPIA DIRECTAMENTE LOS CAMPOS DEL CSV*/
/*EL CSV TIENE QUE ESTAR PERFECTAMENTE FORMADO O SE COPIARAN LOS DEFECTOS TAMBIEN*/
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeederAutomatica extends Seeder {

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
                // Combina encabezados con valores para crear un array asociativo
                $data = array_combine($header, $row);

                // Agrega timestamps si la tabla los requiere
                $data['created_at'] = now();
                $data['updated_at'] = now();

                // Inserta los datos directamente en la tabla
                DB::table('tabla')->insert($data);
            }

            // Cierra el archivo CSV
            fclose($handle);
        } else {
            // Mensaje de error si no se pudo abrir el CSV
            $this->command->error("No se pudo abrir el archivo CSV: {$file}");
        }
    }
}
