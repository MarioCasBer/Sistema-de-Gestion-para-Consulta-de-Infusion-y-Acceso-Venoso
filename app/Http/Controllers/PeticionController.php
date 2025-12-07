<?php

namespace App\Http\Controllers;

use App\Models\Peticion;
use App\Models\Paciente;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeticionController extends Controller {

    public function index(Request $request) {
        $campo_orden = $request->get('orden', 'fecha'); // columna por defecto
        $direccion = $request->get('direccion', 'asc'); // dirección por defecto

        $query = Peticion::with(['paciente', 'peticionario']);

        if ($campo_orden == 'prioridad') {
            $query->orderByRaw("CASE prioridad 
                WHEN 'urgente' THEN 1 
                WHEN 'alta' THEN 2 
                WHEN 'normal' THEN 3 
            END {$direccion}");
        } else {
            $query->orderBy($campo_orden, $direccion);
        }

        $peticiones = $query->get();

        return view('peticiones.index', compact('peticiones', 'campo_orden', 'direccion'));
    }

    public function show() {
        
    }

    public function create() {
        $pacientes = Paciente::all();
        $empleados = Empleado::all();
        return view('peticiones.create', compact('pacientes', 'empleados'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'paciente_nhc' => 'required|string|exists:pacientes,nhc',
            'peticionario_id' => 'required|integer|exists:empleados,id_emple',
            'tipo_via' => 'required|string',
            'prioridad' => 'required|string',
            'motivo_pet' => 'required|string',
            'observaciones' => 'nullable|string',
        ]);

        //Campos automáticos
        $validated['fecha_pet'] = Carbon::now()->format('Y-m-d');
        $validated['hora_pet'] = Carbon::now()->format('H:i');
        $validated['estado'] = 'pendiente';

        Peticion::create($validated);

        return redirect()->route('peticiones.index')->with('success', 'Petición creada correctamente');
    }

    public function edit($id_pet) {
        $peticion = Peticion::findOrFail($id_pet);
        $pacientes = Paciente::all();
        $empleados = Empleado::all();

        return view('peticiones.edit', compact('peticion', 'pacientes', 'empleados'));
    }

    public function update(Request $request, $id_pet) {
        $peticion = Peticion::findOrFail($id_pet);

        $validated = $request->validate([
            'fecha_pet' => 'required|date',
            'hora_pet' => 'required',
            'paciente_nhc' => 'required|string|exists:pacientes,nhc',
            'peticionario_id' => 'required|integer|exists:empleados,id_emple',
            'tipo_via' => 'required|string',
            'prioridad' => 'required|string',
            'estado' => 'required|string',
            'motivo_pet' => 'required|string',
            'observaciones' => 'nullable|string',
        ]);

        $peticion->update($validated);

        return redirect()->route('peticiones.index')->with('success', 'Petición actualizada correctamente');
    }

    public function destroy($id_pet) {
        $peticion = Peticion::findOrFail($id_pet);
        $peticion->delete();

        return redirect()->route('peticiones.index')->with('success', 'Petición eliminada correctamente');
    }

    public function asignarAgenda(Request $request, Peticion $peticion) {
        $fecha_agenda = $request->get('fecha_agenda', Carbon::today()->format('Y-m-d'));
        $fecha_agenda = Carbon::parse($fecha_agenda);

        // Duración según tipo de vía
        $duracion = $peticion->tipo_via === 'cura' ? 30 : 120;

        // Última hora ocupada ese día (solo peticiones agendadas)
        $ultima_peticion = Peticion::whereDate('fecha_agenda', $fecha_agenda)
                ->orderByDesc('hora_agenda')
                ->first();

        if ($ultima_peticion && $ultima_peticion->hora_agenda) {
            $hora_inicio = Carbon::parse($ultima_peticion->hora_agenda)->addMinutes($duracion);
        } else {
            $hora_inicio = Carbon::createFromTime(9, 0);
        }

        // Guardamos en la petición
        $peticion->fecha_agenda = $fecha_agenda->format('Y-m-d');
        $peticion->hora_agenda = $hora_inicio->format('H:i');
        $peticion->estado = 'aceptada';
        $peticion->save();

        return response()->json([
                    'success' => true,
                    'hora_asignada' => $hora_inicio->format('H:i'),
                    'mensaje' => "Petición agendada para el día {$fecha_agenda->format('d/m/Y')}"
        ]);
    }

    // PeticionController.php
    public function calcularHora(Request $request) {
        $request->validate(['fecha_agenda' => 'required|date']);

        $fecha_agenda = Carbon::parse($request->fecha_agenda);

        $ultima_peticion = Peticion::whereDate('fecha_agenda', $fecha_agenda)
                ->orderByDesc('hora_agenda')
                ->first();

        if ($ultima_peticion) {
            $hora_inicio = Carbon::parse($ultima_peticion->hora_agenda)
                    ->addMinutes($ultima_peticion->tipo_via === 'cura' ? 30 : 120);
        } else {
            $hora_inicio = Carbon::createFromTime(9, 0);
        }

        return response()->json([
                    'hora_calculada' => $hora_inicio->format('H:i'),
                    'mensaje' => $fecha_agenda->isToday() ? 'Citado para hoy' : 'Citado para ' . $fecha_agenda->format('d/m/Y')
        ]);
    }
}
