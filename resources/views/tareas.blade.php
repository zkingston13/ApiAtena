@extends('layout/app')

@section('titulo','Tareas')

@section('contenido')
    <main class="flex-1 overflow-y-auto">
            <div class="container mx-auto px-6 py-8 max-w-full">
                 <!-- Header -->
                
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Tareas</h1>
                    </div>
                    <div class="flex items-center space-x-4">                        
                        <!-- Notificaciones -->
                        <button class="relative p-2 rounded-full hover:bg-gray-100">
                            <i class="fas fa-bell text-gray-600 text-xl"></i>
                            <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500"></span>
                        </button>
                       
                    </div>
                </div>

                @foreach ($tareas as $tarea)
                <div class="flex flex-col gap-8 p-10">
                    <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4 border-blue-300">
                        <p class="text-gray-400">
                            {{ $tarea->fecha_inicio }} - {{ $tarea->fecha_fin }}
                        </p>
                
                        <div class="flex flex-row justify-between gap-20">
                            <h2 class="text-xl font-bold">{{ $tarea->titulo }}</h2>

                           <div class="flex flex-column gap-2">
                             {{-- Para actualizar/editar --}}

                             @if(Auth::user()->esDocente())
                            <a href="/tarea/{{ $tarea->id_tarea }}/editar" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                    <form action="/tarea/{{ $tarea->id_tarea }}/eliminar" method="POST"
                    onsubmit="return confirm('¿Seguro que deseas eliminar esta tarea?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        Eliminar
                    </button>
                    
                    </form>
                    @endif
                           </div>
                        </div>
                
                        <div class="text-sm text-gray-700 mt-2">
                            <strong>Plataforma:</strong> {{ $tarea->plataforma }} <br>
                            <strong>Descripción:</strong> {{ $tarea->descripcion }}
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            
<form id="formularioTareas" class="max-w-sm mx-auto space-y-4"  action="/tareas" method="POST">
    @csrf
<h2 class="text-blue-8002">Agregar tarea</h2>
    <div>
        <label for="asignacion_id" class="block text-sm font-medium text-gray-700">
            Seleccionar Asignación Existente
        </label>
        <select name="asignacion_id" id="asignacion_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @foreach($asignaciones as $asignacion)
               <option value="{{ $asignacion->id_asignacion }}" 
                    {{ old('asignacion_id') == $asignacion->id_asignacion ? 'selected' : '' }}>
                    {{ $asignacion->docente->nombre }} {{ $asignacion->docente->apellidoP }} - 
                    {{ $asignacion->materia->nombre }} - 
                    Grupo: {{ $asignacion->grupo->grado }}{{ $asignacion->grupo->grupo }}
                </option>
            @endforeach
        </select>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Titulo de la tarea</label>
        <input type="text" id="titulo" name="titulo" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-2.5 py-2 shadow-xs placeholder:text-body" placeholder="" required />
    </div>
    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Plataforma</label>
        <input type="text" id="plataforma" name="plataforma" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required />
    </div>
  
    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Descripcion</label>
        <textarea name="descripcion" id="descripcion" name="descripcion" cols="10" rows="10" class="bg-neutral-secondary-medium border border-default-medium text-heading text-base rounded-base focus:ring-brand focus:border-brand block w-full px-3.5 py-3 shadow-xs placeholder:text-body""></textarea>
    </div>

    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Fecha inicio</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required />
    </div>
    <div>
        <label for="visitors" class="block mb-2.5 text-sm font-medium text-heading">Fecha fin</label>
        <input type="date" id="fecha_fin" name="fecha_fin" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required />
    </div>

    <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white text-bold bg-blue-300 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
              Agregar tarea
          </button>
</form>

@endsection