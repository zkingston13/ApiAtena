@extends('layout/app')

@section('titulo','Tareas')

@section('contenido')

<main class="flex-1 overflow-y-auto">
  <div class="py-8 px-4 w-200 lg:py-16 content-center">
<form action="/admin/tarea/{{ $tarea->id_tarea}}/actualizar" method="POST">
        @csrf
        @method('PUT')
<h2 class="text-blue-8002">Agregar tarea</h2>
    <div>
         <label for="asignacion_id" class="block text-sm font-medium text-gray-700">
            Seleccionar Asignación Existente
        </label>
        <select name="asignacion_id" id="asignacion_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">Seleccione una asignación...</option>
            @foreach($asignaciones as $asignacion)
                <option value="{{ $asignacion->id_asignacion }}">
                    {{ $asignacion->docente->nombre }} {{ $asignacion->docente->apellidoP }} - 
                    {{ $asignacion->materia->nombre }} - 
                    {{ $asignacion->grupo->grado }}{{ $asignacion->grupo->grupo }}
                </option>
            @endforeach
        </select>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Titulo de la tarea</label>
        <input type="text" id="titulo" name="titulo" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-2.5 py-2 shadow-xs placeholder:text-body" placeholder="" required value="{{ $tarea->titulo }}" />
    </div>
    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Plataforma</label>
        <input type="text" id="plataforma" name="plataforma" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required value="{{ $tarea->plataforma }}"/>
    </div>
  
    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Descripcion</label>
        <textarea name="descripcion" id="descripcion" name="descripcion" cols="10" rows="10" class="bg-neutral-secondary-medium border border-default-medium text-heading text-base rounded-base focus:ring-brand focus:border-brand block w-full px-3.5 py-3 shadow-xs placeholder:text-body">{{ $tarea->descripcion }}</textarea>
    </div>

    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Fecha inicio</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required value="{{ $tarea->fecha_inicio }}"/>
    </div>
    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Fecha fin</label>
        <input type="date" id="fecha_fin" name="fecha_fin" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required value="{{ $tarea->fecha_fin }}"/>
    </div>

    <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white text-bold bg-blue-300 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
              Actualizar tarea
          </button>
</form>

@endsection