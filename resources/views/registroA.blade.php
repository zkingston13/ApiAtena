<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite('resources/css/app.css')
</head>
<body>
    <section class="bg-gray-50 dark:bg-gray-1800">
        <div class="h-full flex flex-col items-center justify-center px-6">
            <a href="#" class="flex items-center gap-5 p-6">
                <img width="70px" height="70px" src="{{ asset('img/logo.png') }}" alt="logo">
                <h1 class="text-xl font-bold text-blue-300 logo-text">Atena</h1>   
            </a>
            <div class="w-full h-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                        Registro de Alumno
                    </h1>
                    
                    <!-- Mensajes de error -->
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <!-- Mensaje de éxito -->
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form class="space-y-4 md:space-y-6" action="{{ route('store.alumno') }}"  enctype=multipart/form-data  method="POST">
                        @csrf
                        
                         <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img id="preview" 
                            src="" 
                            alt="Avatar" 
                            class="w-full h-full object-cover">                            
                    </div>

                    <input type="file" 
                        id="imagen"
                        name="imagen"
                        accept="image/jpgs">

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
                        <!-- Nombre -->
                        <div>
                            <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nombre</label>
                            <input type="text" 
                                   name="nombre" 
                                   id="nombre" 
                                   value="{{ old('nombre') }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                   placeholder="Escribe tu nombre" 
                                   required>
                        </div>
                        
                        <!-- Apellidos -->
                        <div class="flex flex-row gap-5">
                            <div class="flex-1">
                                <label for="apellidoP" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Apellido Paterno</label>
                                <input type="text" 
                                       name="apellidoP" 
                                       id="apellidoP"
                                       value="{{ old('apellidoP') }}"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                       placeholder="Escribe tu primer apellido" 
                                       required>
                            </div>
                            <div class="flex-1">
                                <label for="apellidoM" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Apellido Materno</label>
                                <input type="text" 
                                       name="apellidoM" 
                                       id="apellidoM"
                                       value="{{ old('apellidoM') }}"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                       placeholder="Escribe tu segundo apellido" 
                                       required>
                            </div>
                        </div>
                        
                        <!-- Correo -->
                        <div>
                            <label for="correo" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Correo electrónico</label>
                            <input type="email" 
                                   name="correo" 
                                   id="correo"
                                   value="{{ old('correo') }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                   placeholder="ejemplo@alumno.utj.edu.mx" 
                                   required>
                            <p class="text-xs text-gray-500 mt-1">Usa tu correo institucional</p>
                        </div>
                        
                        <!-- Contraseña -->
                        <div>
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contraseña</label>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   placeholder="••••••••" 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                   required>
                        </div>
                        
                        <!-- Confirmar Contraseña -->
                        <div>
                            <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirmar Contraseña</label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation" 
                                   placeholder="••••••••" 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                   required>
                        </div>
                        
                        <!-- Matrícula -->
                        <div>
                            <label for="matricula" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Matrícula</label>
                            <input type="text" 
                                   name="matricula" 
                                   id="matricula"
                                   value="{{ old('matricula') }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                   placeholder="21xxxxxxxx" 
                                   required>
                        </div>
                        
                               <!-- Grupo (SELECT en lugar de input) -->
         <div class="w-full">
                  
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Grupo</label>
                <select name="grupo_id" required class="bg-gray-50 border rounded-lg p-2.5 w-full">
                    @foreach($grupos as $grupo)
                        <option value="{{ $grupo->id_grupo }}">
                            {{ $grupo->grado }}{{ $grupo->grupo }} - {{ $grupo->carrera }}
                        </option>
                    @endforeach
                </select>

              </div>
                        
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Registrarse
                        </button>
                        
                        <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                            ¿Ya tienes una cuenta? 
                            <a href="/login" class="font-medium text-blue-600 hover:underline dark:text-blue-500">
                                Inicia sesión aquí
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- JavaScript para debug -->
    <script>
        // Verificar datos antes de enviar
        document.querySelector('form').addEventListener('submit', function(e) {
            const correo = document.getElementById('correo').value;
            const grupo = document.getElementById('grupo_id').value;
            
            if (!correo) {
                alert('El correo electrónico es requerido');
                e.preventDefault();
                return false;
            }
            
            if (!grupo) {
                alert('Debes seleccionar un grupo');
                e.preventDefault();
                return false;
            }
            
            console.log('Enviando formulario con:', {
                correo: correo,
                grupo_id: grupo
            });
        });
        
        // Mostrar valores en consola
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Formulario cargado');
            document.querySelectorAll('input, select').forEach(el => {
                el.addEventListener('change', function() {
                    console.log(`${this.name}: ${this.value}`);
                });
            });
        });
    </script>
</body>
</html>