@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Reserva confirmada</h3>

    <p><strong>Taller ID:</strong> {{ $datos['taller_id'] }}</p>
    <p><strong>Fecha:</strong> {{ $datos['fecha'] }}</p>
    <p><strong>Hora:</strong> {{ $datos['hora'] }}</p>
    <p><strong>Nombre:</strong> {{ $datos['nombre'] }}</p>
    <p><strong>Teléfono:</strong> {{ $datos['telefono'] ?? '—' }}</p>
</div>
@endsection
