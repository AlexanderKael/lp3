<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function crear($tallerId)
    {
        $disponibilidad = [
            '2025-11-18' => ['09:00','10:00'],
            '2025-11-19' => ['11:00','14:00'],
        ];

        return view('reservas.crear', compact('tallerId', 'disponibilidad'));
    }

    public function guardar(Request $request)
    {
        $datos = $request->only(['taller_id','fecha','hora','nombre','telefono']);
        return view('reservas.confirmar', compact('datos'));
    }
}
