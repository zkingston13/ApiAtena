@extends('/layout/app')
@section('app', ' Mostrar ')
@section('contenido')
 <!-- Contenido principal -->
        <main class="flex-1 overflow-y-auto">
    <section >
  <div class="py-8 px-4 mx-auto text-center lg:py-16 lg:px-6">
      <div class="mx-auto mb-8 max-w-screen-sm lg:mb-16">
          <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900">Profesores Utj</h2>
         
      </div> 
       
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default p-5">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-bold text-blue-800 bg-neutral-secondary-soft border-b rounded-base border-default">
            <tr>
                <th>Imagen</th>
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
                    Correo
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                   Tutor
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
            @foreach ($docentes as $docente)
            
            <tr class="bg-neutral-primary border-b border-default">
                  <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                 <img class="mx-auto mb-4 w-36 h-36"
     src="{{ asset($docente->usuario->imagen ?? 'storage/imagenes/admin/docente_default.jpg') }}">

                </th>
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                  {{$docente->nombre}}
                </th>
                <td class="px-6 py-4">
                     {{$docente->apellidoP}}
                </td>
                <td class="px-6 py-4">
                     {{$docente->apellidoM}}
                </td>
                <td class="px-6 py-4">
                   {{$docente->correo}}
                </td>
                <td class="px-6 py-4">
                     {{$docente->tutor ? 'Sí' : 'No'}}
                </td>
                 @if($docente?->id_docente)
                 <td class="px-6 py-4">
                    <a href="/admin/{{ $docente->id_docente }}/editar">
                    Editar</a>
                </td>
                  <td class="px-6 py-4">
                     
                      <form action="/admin/{{ $docente->id_docente }}/eliminar" method="POST"
          onsubmit="return confirm('¿Seguro que deseas eliminar este docente?');">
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
     
  </div>
</section>

<section>
  <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
      <h2 class="mb-4 text-xl font-bold text-gray-900">Agregar Docente</h2>
      <form action="{{ url('/admin/store') }}" method="POST" enctype="multipart/form-data">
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
                  <input type="text" name="apellidoP" id="apellidoP" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Perez" required="">
              </div>
              <div class="w-full">
                  <label for="price" class="block mb-2 text-sm font-medium text-gray-900">Apellido Materno</label>
                  <input type="text" name="apellidoM" id="apellidoM" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Martinez" required="">
              </div>
              <div>
                  <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Correo</label>
                 <input type="email" name="correo" id="correo" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="juanperez@utj.edu.mx" required="">
          </div>
            
          <div class="sm:col-span-2">
    <label class="block mb-2 text-sm font-medium">Contraseña</label>
    <input type="password" name="password"
       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="********"
        required>
</div>

          <div>
            <input type="checkbox" id="tutor" name="tutor" value="Tutor">
            <label for="vehicle1">¿Es tutor?</label><br>
          </div>
          <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white text-bold bg-blue-300 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
              Agregar docente
          </button>
      </form>
  </div>
</section>
@endsection