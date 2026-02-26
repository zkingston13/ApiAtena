@extends('layout.app')

@section('app', 'Asignaciones')

@section('contenido')
<main class="flex-1 overflow-y-auto">
<div class="container mx-auto px-6 py-8">
      <h2 class="mb-4 text-xl font-bold text-gray-900">Asignar</h2>
      <form action="/admin/asignacion" method="POST">
        @csrf
          <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
            
              <div class="sm:col-span-2">
                  <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900">Nombre</label>
                  {{-- Docentes --}}
                <label for="id_docente" class="block text-sm font-medium text-gray-700">
                Selecciona un docente
                </label><br>
                <select name="id_docente" id="asignacion_id" class="mt-1 block w-70 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($docentes as $docente)
                <option value="{{ $docente->id_docente }}" 
                    {{ old('docente_id') == $docente->id_docente ? 'selected' : '' }}>
                    {{ $docente->nombre }} {{ $docente->apellidoP }} - 
                    {{ $docente->apellidoM }}
                </option>
                @endforeach
                </select>
              </div>
                  {{--Materias--}}
              <div class="w-auto">
                <label for="id_materia" class="block text-sm font-medium text-gray-700">
                Selecciona la materia que va a impartir
                </label><br>
                <select name="id_materia" id="asignacion_id" class="mt-1 block w-70 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($materias as $materia)
                <option value="{{ $materia->id_materia }}" 
                    {{ old('id_materia') == $materia->id_materia ? 'selected' : '' }}>
                    {{ $materia->nombre }}
                </option>
                @endforeach
                </select>
                </div>
                  {{-- Grupos --}}
                <div class="w-full">
                <label for="id_grupo" class="block text-sm font-medium text-gray-700">
                Selecciona el grupo que tendra acargo
                </label>
                <select name="id_grupo" id="asignacion_id" class="mt-1 block w-90 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($grupos as $grupo)
                        <option value="{{ $grupo->id_grupo }}">
                            {{ $grupo->grado }}{{ $grupo->grupo }} - {{ $grupo->carrera }}
                        </option>
                @endforeach
                </select>
              </div>
          <button type="submit" class="inline-flex w-30 items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white text-bold bg-blue-300 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
              Guardar
          </button>
      </form>
  </div>
<br><br>
<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default p-5">
    <table class="w-auto text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-bold text-blue-800 bg-neutral-secondary-soft border-b rounded-base border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    Numero de asignacion
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Docente
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Grupo Asignado
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Materia
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Editar
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Eliminar
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($asignaciones as $asignacion)
            <tr class="bg-neutral-primary border-b border-default">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $asignacion->id_asignacion }}
                </th>
                <td class="px-6 py-4">
                    {{$asignacion->grupo->carrera}}  {{$asignacion->grupo->grado}}  {{$asignacion->grupo->grupo}}
                </td>
                <td class="px-6 py-4">
                    {{$asignacion->materia->nombre}}
                </td>
                <td class="px-6 py-4">
                    {{$asignacion->docente->nombre}}   {{$asignacion->docente->apellidoP}}  {{$asignacion->docente->apellidoM}}
                </td>
                 @if($asignacion?->id_asignacion)
                 <td class="px-6 py-4">
                    <a href="/admin/asignacion/{{ $asignacion->id_asignacion }}/editar">
                    Editar</a>
                </td>
                  <td class="px-6 py-4">
        <form action="{{ route('asignacion.eliminar', $asignacion->id_asignacion) }}" method="POST"
        onsubmit="return confirm('¿Seguro que deseas eliminar esta asignacion?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:text-red-800">
            Eliminar
        </button>
        </form>        
        @else
            <span class="text-gray-400">Sin ID</span>
        @endif   
        </td>
        </tr>
    @endforeach
        </tbody>
    </table>
</div>

@endsection