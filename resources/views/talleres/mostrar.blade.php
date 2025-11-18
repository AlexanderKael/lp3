@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $taller['nombre'] }}</h2>
    <p><strong>Dirección:</strong> {{ $taller['direccion'] }}</p>

    <h4>Servicios</h4>
    <ul>
        @foreach($taller['servicios'] as $s)
            <li>{{ $s }}</li>
        @endforeach
    </ul>

    <a href="{{ route('reservas.crear', $taller['id']) }}" class="btn btn-success">Reservar cita</a>
</div>
@endsection
