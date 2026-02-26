@extends('layout.app')

@section('app', 'Horario')

@section('contenido')

<main class="flex-1 overflow-y-auto">
<div class="container mx-auto px-6 py-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Horario</h1>
    </div>

    <!-- Tabla -->    
    <div class="overflow-x-auto">
       <table class="w-full border border-gray-300 text-center">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">Hora</th>
            @if ( $horarios->isEmpty() )
            <th>Lunes</th>
            <th>Martes</th>
            <th>Miercoles</th>
            <th>Jueves</th>
            <th>Viernes</th>
            <th>Sabado</th>
            @endif
            @foreach ($horarios as $h)
            
            <th class="border p-2">{{ $h->dia }}</th>          
            @endforeach
        </tr>
        </thead>
        <tbody>
            @if ( $horarios->isEmpty() )
            <td class="border p-2">
            <br>
                7:00-7:50 <hr><br>
                7:50-8:40 <hr><br>
                9:10-10:00<hr><br>
                10:00-10:50<hr><br>
                10:50-11:40<hr><br>
                11:40-12:30<hr><br>
                12:30-13:20<hr><br>
                13:20-14:10
            </td>
            <td>

            </td>
            @endif
            @foreach ($horarios as $h)
            <tr>
            <td class="border p-2">
                {{ $h->hora_inicio }} - {{ $h->hora_fin }} <hr><br>
            </td>
            <td class="border p-2">
                {{ $h->materia }}
                {{ $h->nombre }} {{ $h->apellidoP }}
                {{ $h->nombre_salon }}
            </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<form action="">
    
</form>

@endsection
