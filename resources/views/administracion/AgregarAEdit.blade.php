@extends('/layout/app')
@section('app', ' Editar ')

@section('contenido')
<!-- Contenido principal -->
<main class="flex-1 overflow-y-auto">
  <div class="py-8 px-4 w-full lg:py-16">
      <h2 class="mb-4 text-xl font-bold text-blue-800">Agregar Alumno</h2>
       <form action="/admin/alumno/{{ $alumno->matricula}}/actualizar" method="POST" enctype="multipart/form-data" >
        @csrf
        @method('PUT')

        <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img id="preview" 
                            src="{{ asset($usuario->imagen) }}" 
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
          <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
              <div class="sm:col-span-2">
                  <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900">Nombre</label>
                  <input type="text" name="nombre" id="nombre" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Juan" required value="{{ $alumno->nombre }}">
              </div>
              <div class="w-full">
                  <label for="brand" class="block mb-2 text-sm font-medium text-gray-900">Apellido Paterno</label>
                  <input type="text" name="apellidoP" id="brand" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Perez" required value="{{ $alumno->apellidoP }}">
              </div>
              <div class="w-full">
                  <label for="brand" class="block mb-2 text-sm font-medium text-gray-900">Apellido Materno</label>
                  <input type="text" name="apellidoM" id="brand" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Martinez" required value="{{ $alumno->apellidoM }}">
              </div>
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
                 <input type="text" name="matricula" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="2124xxxxxx" required value="{{ $alumno->matricula }}">
              </div>
              <div class="flex flex-col">
                <h2 class="mb-4 text-xl font-bold text-blue-800">Datos del usuario</h2> 
              <div>
                  <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Correo</label>
                 <input type="email" name="correo" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="2124xxxxxx@soy.utj.edu.mx" required value="{{ $usuario->correo }}">
              </div> 
              <hr> 
              </div>

              </div>
              <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white text-bold bg-blue-300 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
              Actualizar alumno
            </button>
      </form>
  </div>

@endsection