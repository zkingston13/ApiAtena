@extends('layout/app')

@section('titulo', 'Materias')

@section('contenido')

    <main class="flex-1 overflow-y-auto">
        <div class="container mx-auto px-6 py-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Materias</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Notificaciones -->
                    <button class="relative p-2 rounded-full hover:bg-gray-100">
                        <i class="fas fa-bell text-gray-600 text-xl"></i>
                        <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500"></span>
                    </button>

                </div>
            </div>
            <!-- Contenido principal: Cursos y Sidebar -->

            @foreach ($asignaciones as $a)
                <div class="flex flex-col gap-3 p-4">

                    <div class="course-card bg-white rounded-xl shadow-md p-4 mb-3 border-l-4 border-blue-800">

                        <h2 class="text-lg font-bold text-gray-800 mb-2">
                            {{ $a->materia->nombre }}
                        </h2>


                        <div class="flex justify-between items-center mb-1">

                            <div class="flex items-center gap-2">
                                <div class="h-7 w-7 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-300 text-sm"></i>
                                </div>

                                <span class="text-gray-700 text-sm">
                                    Imparte:
                                    <span class="font-medium">{{ $a->docente->nombre }}</span>
                                </span>
                            </div>
                            <span class="text-gray-700 text-sm">
                                Correo:
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-md text-sm">

                                    {{ $a->docente->correo }}
                                </span>
                            </span>
                        </div>


                    </div>
                </div>
            @endforeach


        </div>
        </div>
    @endsection
