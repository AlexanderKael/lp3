<?php

namespace App\Http\Controllers;

class TallerController extends Controller
{
    public function index()
    {
        $talleres = [
            ['id' => 1, 'nombre' => 'Taller El Rápido', 'direccion' => 'Av. Central 123', 'distancia' => '0.8 km'],
            ['id' => 2, 'nombre' => 'Mecánica Express', 'direccion' => 'Calle Sol 45', 'distancia' => '1.7 km'],
        ];

        return view('talleres.index', compact('talleres'));
    }

    public function mostrar($id)
    {
        $taller = [
            'id' => $id,
            'nombre' => "Taller #$id",
            'direccion' => 'Dirección ejemplo',
            'servicios' => ['Cambio de aceite', 'Revisión de frenos', 'Alineación'],
            'horarios' => ['09:00', '10:00', '11:00']
        ];

        return view('talleres.mostrar', compact('taller'));
    }
}
