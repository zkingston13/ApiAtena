@extends('layout/app')

@section('titulo','Mensajes')

@section('contenido')
    <main class="flex-1 overflow-y-auto">
            <div class="container mx-auto px-6 py-8 max-w-full">
                 <!-- Header -->
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Mensajes</h1>                    </div>
                    <div class="flex items-center space-x-4">                        
                        <!-- Notificaciones -->
                        <button class="relative p-2 rounded-full hover:bg-gray-100">
                            <i class="fas fa-bell text-gray-600 text-xl"></i>
                            <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500"></span>
                        </button>
                       
                    </div>
                </div>

         <div class="flex flex-col gap-4 p-5">
            
        <div class="course-card bg-white rounded-xl shadow-md p-5 mb-6 border-l-4">
            <p class="text-gray-300">18/01/2026</p>
            <div class="text-xl">Titulo del mensaje</div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>
        </div>
        <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4">
            <p class="text-gray-300">18/01/2026</p>
            <div class="text-xl">Titulo del mensaje</div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>
        </div>
        <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4">
            <p class="text-gray-300">18/01/2026</p>
            <div class="text-xl">Titulo del mensaje</div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>
        </div>
        <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4">
            <p class="text-gray-300">18/01/2026</p>
            <div class="text-xl">Titulo del mensaje</div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>
        </div>
        </div>
        </div>
@endsection