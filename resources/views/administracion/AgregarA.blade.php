@extends('/layout/app')
@section('app', ' Agregar ')

@section('contenido')

 <!-- Contenido principal -->
        <main class="flex-1 overflow-y-auto">
  <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
      <h2 class="mb-4 text-xl font-bold text-blue-800">Agregar Alumno</h2>
      <form  action="/admin/alumnos" method='POST' enctype="multipart/form-data">
        @csrf

          <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
            <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img id="preview" 
                            src="" 
                            alt="" 
                            class="w-full h-full object-cover">                            
                    </div>

                    <input type="file" 
                        id="imagen"
                        name="imagen"
                        accept="image/jpg">

                         <script>
                    document.getElementById('imagen').addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                document.getElementById('preview').src = e.target.result;
                            }
                            reader.readAsDataURL(file);
                        }
                    });
                    </script>

              <div class="sm:col-span-2">
                  <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900">Nombre</label>
                  <input type="text" name="nombre" id="nombre" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Juan" required="">
              </div>
              <div class="w-full">
                  <label for="brand" class="block mb-2 text-sm font-medium text-gray-900">Apellido Paterno</label>
                  <input type="text" name="apellidoP" id="brand" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Perez" required="">
              </div>
              <div class="w-full">
                  <label for="brand" class="block mb-2 text-sm font-medium text-gray-900">Apellido Materno</label>
                  <input type="text" name="apellidoM" id="brand" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Martinez" required="">
              </div>
               <!-- Grupo (SELECT en lugar de input) -->
         <div class="w-full">
                  
                <label class="block mb-2 text-sm font-medium">Grupo</label>
                <select name="grupo_id" required class="bg-gray-50 border rounded-lg p-2.5 w-full">
                    @foreach($grupos as $grupo)
                        <option value="{{ $grupo->id_grupo }}">
                            {{ $grupo->grado }}{{ $grupo->grupo }} - {{ $grupo->carrera }}
                        </option>
                    @endforeach
                </select>

              </div>
              <div>
                  <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Matricula</label>
                 <input type="text" name="matricula" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="2124xxxxxx" required="">
              </div>
              <div class="flex flex-col">
                <h2 class="mb-4 text-xl font-bold text-blue-800">Datos del usuario</h2> 
              <div>
                  <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Correo</label>
                 <input type="email" name="correo" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="2124xxxxxx@soy.utj.edu.mx" required="">
              </div> 
              <hr>
               <div>
                  <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Contraseña</label>
                 <input type="password" name="password" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="********" required="">
              </div> 
              </div>

              </div>
              <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white text-bold bg-blue-300 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
              Agregar alumno
            </button>
      </form>
  </div>


<form class="max-w-md mx-auto" action="/admin/alumnos">   
    <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Buscar</label>
    <div class="relative">
        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
        </div>
        <input type="search" id="search" class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Buscar Alumno" required />
        <button type="button" class="absolute end-1.5 bottom-1.5 text-white bg-blue-300 hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Buscar</button>
    </div>
</form>
<br><br>
<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default p-5">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-bold text-blue-800 bg-neutral-secondary-soft border-b rounded-base border-default">
            <tr>
                 <th scope="col" class="px-6 py-3 font-medium" >Imagen</th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Nombre
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Apellido Paterno
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Apellido Materno
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Matricula
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Grupo
                </th>
                <th>
                    Editar
                </th>
                 <th scope="col" class="px-6 py-3 font-medium">
                   Eliminar
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $alumno)
                <tr class="bg-neutral-primary border-b border-default">
                     <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                 <img class="mx-auto mb-4 w-36 h-36"
               src="{{ asset($alumno->usuario->imagen ?? 'storage/usuarios/usuario_default.jpg') }}">

                </th>
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                   {{$alumno->nombre}}
                </th>
                <td class="px-6 py-4">
                    {{$alumno->apellidoP}}
                </td>
                <td class="px-6 py-4">
                    {{$alumno->apellidoM}}
                </td>
                <td class="px-6 py-4">
                    {{$alumno->matricula}}
                </td>
                <td class="px-6 py-4">
                    {{ $alumno->grupo->grado }} - {{ $alumno->grupo->grupo }}{{ $alumno->grupo->carrera }}
                </td>
                <td>
                    <a href="/admin/alumno/{{ $alumno->matricula }}/editar">
                        Editar
                    </a>
                </td>

                <td class="px-6 py-4"> 
                    
                    <form action="/admin/alumno/{{ $alumno->matricula }}/eliminar" method="POST"
                    onsubmit="return confirm('¿Seguro que deseas eliminar este alumno?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        Eliminar
                    </button>

                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection