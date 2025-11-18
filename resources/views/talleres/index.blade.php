@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Talleres cercanos</h1>

    <table class="table">
        <thead><tr><th>Nombre</th><th>Dirección</th><th>Distancia</th><th>Acción</th></tr></thead>
        <tbody>
            @foreach($talleres as $t)
                <tr>
                    <td>{{ $t['nombre'] }}</td>
                    <td>{{ $t['direccion'] }}</td>
                    <td>{{ $t['distancia'] }}</td>
                    <td>
                        <a href="{{ route('talleres.mostrar', $t['id']) }}" class="btn btn-sm btn-primary">Ver</a>
                        <a href="{{ route('reservas.crear', $t['id']) }}" class="btn btn-sm btn-success">Reservar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
