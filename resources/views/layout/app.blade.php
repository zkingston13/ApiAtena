<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atena App @yield('app')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconos <link rel="stylesheet" href="../css/app.css">-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Contenedor principal con flex -->
    <div class="flex min-h-screen">
        <!-- Menú lateral izquierdo -->
        <aside id="sidebar" class="w-64 bg-white border-r border-gray-200 shadow-sm flex flex-col transition-all duration-300">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-5">
                        <a href="/"><img src="{{ asset('img/logo.png') }}" alt="" width="60px" height="60px"></a>
                    <div>
                        <h1 class="text-xl font-bold text-blue-300 logo-text">Atena</h1>
                        <p class="text-xs text-gray-500 logo-text">Plataforma escolar</p>
                    </div>
                </div>
            </div>
            
            <!-- Menú de navegación -->
            <nav class="flex-1 p-4">
                <ul class="space-y-1">
                    <!-- Dashboard -->
                    <li>
                        <a href="/dashboard" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-home text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- Mis Clases -->
                    <li>
                        <a href="/materias" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-book-open text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Mis Clases</span>
                            <span class="ml-auto bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded menu-text">4</span>
                        </a>
                    </li>
                    
                    <!-- Calendar -->
                    <li>
                        <a href="/horario" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-calendar-alt text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Calendario</span>
                        </a>
                    </li>
                    
                    <!-- mensajes -->
                    <li>
                        <a href="/mensajes" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-envelope text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">mensajes</span>
                            <span class="ml-auto bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded menu-text">3</span>
                        </a>
                    </li>
                    
                     <!-- Tareas -->
                    <li>
                        <a href="/tareas" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-book text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Tareas</span>
                            <span class="ml-auto bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded menu-text">3</span>
                        </a>
                    </li>
                    
                    @if(Auth::user()->esDocente())
   


                    <!-- Separador -->
                    <li class="pt-6">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-2 menu-text">Administracion</p>
                    </li>
                    

                 
                    <!-- Profile -->
                    <li>
                        <a href="/admin/mostrar" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-user text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Docentes</span>
                        </a>
                    </li>

                    <li>
                        <a href="/admin/asignacion" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-pen text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Asignaciones</span>
                        </a>
                    </li>

                    <!-- Settings -->
                    <li>
                        <a href="/admin/alumnos" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent">
                            <i class="fas fa-school text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Alumnos</span>
                        </a>
                    </li>
                    <br>
                    
                </ul>
                      @endif
                <div class="flex flex-col p-6 gap-3">
                    <a href="/perfil" class="menu-item flex items-center px-4 py-3 rounded-lg border-l-4 border-transparent mt-3 px-4 py-2 bg-blue-300  ">
                          <i class="fas fa-user text-gray-500 mr-3 text-lg"></i>
                            <span class="font-medium menu-text">Perfil</span>
                    </a>

                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-blue-300 px-4 py-2 text-white hover:bg-blue-400">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </nav>
           
        </aside>
     
        <!-- Contenido principal -->
        @yield('contenido')
        
                <!-- Footer -->
                <div class="mt-12 pt-6 border-t border-gray-200 text-center text-gray-500 text-sm">
                    <p>Atena &copy; 2020 - Plataforma de aprendizaje en línea</p>
                </div>
            </div>
        </main>
    </div>
    <script src="../js/app.js"></script>
</body>
</html>