<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Docente</title>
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
                        Registro de Docente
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

                    <form class="space-y-4 md:space-y-6" action="{{ route('store.docente') }}"  enctype=multipart/form-data method="POST">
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
                                       placeholder="Primer apellido" 
                                       required>
                            </div>
                            <div class="flex-1">
                                <label for="apellidoM" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Apellido Materno</label>
                                <input type="text" 
                                       name="apellidoM" 
                                       id="apellidoM"
                                       value="{{ old('apellidoM') }}"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                       placeholder="Segundo apellido" 
                                       required>
                            </div>
                        </div>
                        
                        <!-- Correo -->
                        <div>
                            <label for="correo" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Correo institucional</label>
                            <input type="email" 
                                   name="correo" 
                                   id="correo"
                                   value="{{ old('correo') }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                   placeholder="ejemplo@utj.edu.mx" 
                                   required>
                            <p class="text-xs text-gray-500 mt-1">Debe terminar con @utj.edu.mx</p>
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
                        
                        <!-- Checkbox Tutor -->
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="tutor" 
                                   name="tutor" 
                                   value="1"
                                   {{ old('tutor') ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="tutor" class="ml-2 text-sm font-medium text-gray-900 dark:text-white">
                                ¿Eres tutor?
                            </label>
                        </div>
                        
                        <!-- Información sobre correo institucional -->
                        <div class="p-4 bg-blue-50 dark:bg-blue-900 rounded-lg">
                            <p class="text-sm text-blue-800 dark:text-blue-200">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Importante:</strong> Solo se aceptan correos institucionales que terminen con <strong>@utj.edu.mx</strong>. 
                                Los correos que no cumplan con este formato serán rechazados automáticamente.
                            </p>
                        </div>
                        
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Registrar como Docente
                        </button>
                        
                        <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                            ¿Eres estudiante? 
                            <a href="{{ route('registro.alumno') }}" class="font-medium text-blue-600 hover:underline dark:text-blue-500">
                                Regístrate como alumno aquí
                            </a>
                        </p>
                        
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
    
    <!-- JavaScript para validación en tiempo real -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const correoInput = document.getElementById('correo');
            const form = document.querySelector('form');
            
            // Validar correo en tiempo real
            correoInput.addEventListener('blur', function() {
                const email = this.value.toLowerCase();
                const isDocenteEmail = email.endsWith('@utj.edu.mx');
                
                if (email && !isDocenteEmail) {
                    this.classList.add('border-red-500');
                    this.classList.remove('border-gray-300');
                    
                    // Mostrar mensaje de error
                    let errorMsg = document.getElementById('email-error');
                    if (!errorMsg) {
                        errorMsg = document.createElement('p');
                        errorMsg.id = 'email-error';
                        errorMsg.className = 'text-red-500 text-xs mt-1';
                        errorMsg.textContent = 'El correo debe terminar con @utj.edu.mx';
                        this.parentNode.appendChild(errorMsg);
                    }
                } else {
                    this.classList.remove('border-red-500');
                    this.classList.add('border-gray-300');
                    
                    const errorMsg = document.getElementById('email-error');
                    if (errorMsg) {
                        errorMsg.remove();
                    }
                }
            });
            
            // Validar antes de enviar
            form.addEventListener('submit', function(e) {
                const correo = correoInput.value.toLowerCase();
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;
                
                // Validar correo institucional
                if (!correo.endsWith('@utj.edu.mx')) {
                    alert('Error: Debes usar un correo institucional que termine con @utj.edu.mx');
                    correoInput.focus();
                    e.preventDefault();
                    return false;
                }
                
                // Validar que las contraseñas coincidan
                if (password !== confirmPassword) {
                    alert('Error: Las contraseñas no coinciden');
                    e.preventDefault();
                    return false;
                }
                
                // Validar longitud de contraseña
                if (password.length < 6) {
                    alert('Error: La contraseña debe tener al menos 6 caracteres');
                    e.preventDefault();
                    return false;
                }
                
                console.log('Enviando formulario de docente:', {
                    correo: correo,
                    esDocente: correo.endsWith('@utj.edu.mx')
                });
                
                return true;
            });
            
            // Mostrar valores en consola para debug
            document.querySelectorAll('input').forEach(el => {
                el.addEventListener('input', function() {
                    if (this.type !== 'password') {
                        console.log(`${this.name}: ${this.value}`);
                    }
                });
            });
        });
    </script>
</body>
</html>