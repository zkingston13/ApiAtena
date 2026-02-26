<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesion</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconos <link rel="stylesheet" href="../css/app.css">-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite('resources/css/app.css')
</head>

<body>
    <section class="bg-gray-50 dark:bg-gray-1800">
        <div class="flex flex-col items-center h-full justify-center">
            <a href="#" class="flex items-center gap-5 p-6">
                <img width="70px" height="70px" src="{{ asset('img/logo.png') }}" alt="logo">
                <h1 class="text-xl font-bold text-blue-300 logo-text">Atena</h1>
            </a>
            <div
                class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1
                        class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                        Inicio de Sesion
                    </h1>
                    <form class="space-y-4 md:space-y-6" action="{{ route('login') }}" method="POST">
                        @csrf
                        <div>
                            <label for="email"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Correo
                                electronico</label>
                            <input type="email" name="email" id="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="correo@utj.edu.mx" required="">
                        </div>
                        <div>
                            <label for="password"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contraseña</label>
                            <input type="password" name="password" id="password" placeholder="••••••••"
                                class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required="">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                </div>
                            </div>
                        </div>
                          @if (session('error'))
                            <div class="mb-4 text-sm text-red-700 bg-red-200 p-3 rounded">
                                {{ session('error') }}
                            </div>
                        @endif
                        <button type="submit"
                            class="w-full text-white bg-blue-300 bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Iniciar
                            sesion</button>
                      

                        <div class="mt-4">
                            <a href="{{ route('google.login') }}"
                                class="w-full flex items-center justify-center gap-3 bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-300">
                                <i class="fa-brands fa-google"></i>
                                Iniciar sesión con Google
                            </a>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-gray-600 dark:text-gray-300 mb-2">
                                ¿No tienes una cuenta?
                            </p>
                            <a href="/registro/alumno"
                                class="w-full inline-block text-center text-white bg-blue-800 hover:bg-blue-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition duration-200">
                                <i class="fas fa-user-plus mr-2"></i>Crear una cuenta como Alumno
                            </a>
                        </div>
                        <div class="text-center mt-4">
                            <p class="text-gray-600 dark:text-gray-300 mb-2">
                            </p>
                            <a href="/registro/docente"
                                class="w-full inline-block text-center text-white bg-blue-800 hover:bg-blue-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition duration-200">
                                <i class="fas fa-user-plus mr-2"></i>Crear una cuenta como Docente
                            </a>
                        </div>





                    </form>
                </div>
            </div>
        </div>
    </section>
    <script src="../js/app.js"></script>
</body>

</html>
