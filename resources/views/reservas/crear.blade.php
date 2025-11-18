@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Reservar cita - Taller {{ $tallerId }}</h3>

    <form action="{{ route('reservas.guardar') }}" method="POST">
        @csrf
        <input type="hidden" name="taller_id" value="{{ $tallerId }}">

        <div class="mb-3">
            <label>Fecha</label>
            <select name="fecha" class="form-control">
                @foreach($disponibilidad as $fecha => $horas)
                    <option value="{{ $fecha }}">{{ $fecha }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Hora</label>
            <select name="hora" class="form-control">
                @foreach(reset($disponibilidad) as $hora)
                    <option value="{{ $hora }}">{{ $hora }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nombre</label>
            <input name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input name="telefono" class="form-control">
        </div>

        <button class="btn btn-success">Confirmar reserva</button>
    </form>
</div>
@endsection
