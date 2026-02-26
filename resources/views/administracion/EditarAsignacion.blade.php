@extends('layout.app')

@section('app', 'Asignaciones')

@section('contenido')

<main class="flex-1 overflow-y-auto">
<div class="container mx-auto px-6 py-8">
      <h2 class="mb-4 text-xl font-bold text-gray-900">Asignar</h2>
      <form action="/admin/asignacion/{{ $asignacion->id_asignacion }}/actualizar" method="POST">
        @csrf
        @method('PUT')
          <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
            
              <div class="sm:col-span-2">
                <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900">Nombre</label>
                {{-- Docentes --}}
                <label for="id_docente" class="block text-sm font-medium text-gray-700">
                Selecciona un docente
                </label><br>
                <select name="id_docente" id="asignacion_id" class="mt-1 block w-70 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                  @foreach($docentes as $docentesin)
                <option value="{{ $docentesin->id_docente }}" 
                    {{ old('docente_id') == $docentesin->id_docente ? 'selected' : '' }}>
                    {{ $docentesin->nombre }} {{ $docentesin->apellidoP }} - 
                    {{ $docentesin->apellidoM }}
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
                  @foreach($materias as $materiaS)
                <option value="{{ $materiaS->id_materia }}" >
                    {{ old('id_materia') == $materiaS->id_materia ? 'selected' : '' }}>
                    {{ $materiaS->nombre }}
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
  @endsection