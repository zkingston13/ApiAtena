@extends('layout/app')

@section('titulo','Perfil')

@section('contenido')
 <main class="flex-1 overflow-y-auto">
            <div class="container mx-auto p-6 max-w-full">

       <!-- tarjeta perfil con nombre, escuela, email (exacto) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 profile-card">
          <!-- avatar y nombre principal en fila -->
          <div class="flex items-start gap-4">
            <!-- avatar circular -->
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white text-3xl font-bold shadow-md">
                <img src="{{ asset($usuario->imagen) }}" 
                    alt="Foto de perfil" 
                    class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
              <h2 class="text-3xl font-black text-gray-800 leading-tight">Finn Campbell</h2>
              <h3 class="text-2xl font-semibold text-indigo-600 -mt-1">Mertens</h3>
              <!-- email y escuela exactos -->
              <div class="mt-3 space-y-1 text-gray-600">
                <div class="flex items-center gap-2"><i class="fas fa-envelope text-indigo-400 w-5"></i> finncamp.mertens@gmail.com</div>
                <div class="flex items-center gap-2"><i class="fas fa-school text-indigo-400 w-5"></i> Universidad Tecnologica de Jalisco</div>
                <div class="flex items-center gap-2"><i class="fas fa-users text-indigo-400 w-5"></i>alumno->grupo->grado alumno->grupo->grupo alumno->grupo->carrera</div>
              </div>
            </div>
          </div>
        </div> <!-- fin tarjeta perfil base -->

          <!-- COLUMNA DERECHA: Ranking (exacto al diseño) -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-3xl border border-slate-200 p-6 profile-card sticky top-6">
          <h4 class="text-xl font-bold text-indigo-800 border-b-2 border-indigo-100 pb-2 mb-4 flex items-center">
            <i class="fas fa-book mr-2 text-indigo-600"></i> Calificaciones
          </h4>
          

          <div class="overflow-x-auto">
            <table class="w-full text-sm">

              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-500 w-12">#</td>
                <td class="py-2 font-bold text-gray-700">Materias</td>
                <td class="py-2 font-bold text-indigo-700 text-right">Total</td>
              </tr>

              <tr class="border-b border-gray-200 bg-gray-50/50">
                <td class="py-1"></td>
                <td class="py-1 text-gray-600 font-medium">5</td>
                <td class="py-1 text-indigo-700 font-bold text-right">9.4</td>
              </tr>

              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#1</td>
                <td class="py-2 text-gray-700">5 estrelas</td>
                <td class="py-2 text-indigo-700 font-bold text-right">6520pts</td>
              </tr>
              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#2</td>
                <td class="py-2 text-gray-700">2 pontos</td>
                <td class="py-2 text-indigo-700 font-bold text-right">3 pontos</td>
              </tr>
              <!-- #4 Equipe Quatro 5875pts -->
              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#4</td>
                <td class="py-2 text-gray-700">Equipe Quatro</td>
                <td class="py-2 text-indigo-700 font-bold text-right">5875pts</td>
              </tr>
              <!-- #5 Equipe Cinco 5800pts -->
              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#5</td>
                <td class="py-2 text-gray-700">Equipe Cinco</td>
                <td class="py-2 text-indigo-700 font-bold text-right">5800pts</td>
              </tr>
              <!-- #6 Equipe Seis 5535pts -->
              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#6</td>
                <td class="py-2 text-gray-700">Equipe Seis</td>
                <td class="py-2 text-indigo-700 font-bold text-right">5535pts</td>
              </tr>
              <!-- #7 Equipe Sete 5535pts -->
              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#7</td>
                <td class="py-2 text-gray-700">Equipe Sete</td>
                <td class="py-2 text-indigo-700 font-bold text-right">5535pts</td>
              </tr>
              <!-- #8 Equipe Oito 5180pts -->
              <tr class="border-b border-gray-200">
                <td class="py-2 font-bold text-gray-600">#8</td>
                <td class="py-2 text-gray-700">Equipe Oito</td>
                <td class="py-2 text-indigo-700 font-bold text-right">5180pts</td>
              </tr>
            </table>
          </div>
          <!-- pequeña nota: se omitió #3, justo como en la imagen original (salta de #2 a #4) -->
          <p class="text-xs text-gray-400 mt-3 italic text-right">ranking parcial · saltos intencionales</p>
        </div>
      </div> <!-- cierra columna derecha -->



@endsection