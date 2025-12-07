<?php

namespace App\Http\Controllers;

use App\Models\Intervencion;
use App\Models\Peticion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AgendaController extends Controller {

    //Muestra la agenda de un día concreto (por defecto hoy)
    public function index(Request $request) {
        $fecha = $request->get('fecha', Carbon::today()->format('Y-m-d'));

        //Traemos las peticiones agendadas para ese día
        $peticiones_agendadas = Peticion::with(['paciente', 'peticionario'])
                ->whereDate('fecha_agenda', $fecha)
                //->where('estado', 'aceptada')  //->where('estado', '!=', 'finalizada')
                ->orderBy('hora_agenda')
                ->get();

        //Contador de peticiones pendientes para badge (Falta implementarlo)
        $pendientes = Peticion::where('estado', 'pendiente')->count();
    
        return view('agenda.index', [
            'fecha' => $fecha,
            'peticiones_agendadas' => $peticiones_agendadas,
        ]);
    }

    //Asignar una petición a la agenda
    public function asignarPeticion(Peticion $peticion) {
        // Duración según tipo de vía (simplificado)
        $duracion = $peticion->tipo_via === 'cura' ? 30 : 120;

        $fecha_agenda = Carbon::today();

        //Calculamos la primera hora libre
        $ultima = Intervencion::whereDate('fecha_agenda', $fecha_agenda)
                ->orderByDesc('hora_agenda')
                ->first();

        if ($ultima) {
            $hora_inicio = Carbon::parse($ultima->hora_agenda)->addMinutes($ultima->duracion);
        } else {
            $hora_inicio = Carbon::createFromTime(9, 0); // Inicio día 09:00
        }

        // Crear intervención
        $peticion->intervenciones()->create([
            'fecha_agenda' => $fecha_agenda,
            'hora_agenda' => $hora_inicio->format('H:i'),
            'duracion' => $duracion,
            'responsable_id' => $peticion->peticionario_id, // Por defecto el peticionario
            'estado' => 'pendiente',
        ]);

        return redirect()->route('agenda.index')->with('success', 'Petición asignada a la agenda.');
    }
}
