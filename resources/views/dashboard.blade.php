@extends('/layout/app')

@section('app', ' Dashboard ')

@section('contenido')

    <head>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

        <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    </head>

    <!-- Contenido principal -->
    <main class="flex-1 overflow-y-auto">
        <div class="container mx-auto px-6 py-8 max-w-full">
            <!-- Header -->
            <div class="flex justify-between items-center mb-10">
                <div>
                    @auth
                        @if(auth()->user()->rol == 'alumno' && auth()->user()->alumno)
                            <h2>Bienvenido {{ auth()->user()->alumno->nombre }}</h2>
                        @elseif(auth()->user()->rol == 'maestro' && auth()->user()->docente)
                            <h2>Bienvenido {{ auth()->user()->docente->nombre }}</h2>
                        @else
                            <h2>Bienvenido {{ auth()->user()->correo }}</h2>
                        @endif
                    @endauth
                    <h1 class="text-3xl font-bold text-gray-800">Mis Clases</h1>
                    <p class="text-gray-600 mt-1">Gestione y realice un seguimiento de su progreso de aprendizaje</p>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Barra de búsqueda -->
                    <div class="relative hidden md:block">
                        <input type="text" placeholder="Buscar clases"
                            class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-blue-800 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>

                    <!-- Notificaciones -->
                    <button class="relative p-2 rounded-full hover:bg-gray-100">
                        <i class="fas fa-bell text-gray-600 text-xl"></i>
                        <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500"></span>
                    </button>

                </div>
            </div>
            <button onclick="centerToUTJ()" class="mt-3 px-4 py-2 bg-blue-300 text-white rounded"> Mostrar Ubicación CCD
            </button>
            <button class="mt-3 px-4 py-2 bg-blue-300 text-white rounded" onclick="getMyLocation()"
                class="current-location-icon"> Mi ubicación </button>
            <br>
            <div id="map" class="w-full h-64 rounded-lg border"></div>
            <br>



            <!-- Contenido principal: Cursos y Sidebar -->
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sección de cursos -->
                <div class="lg:w-2/3">
                    <!-- Curso 1: Operating System -->
                    <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4 border-blue-800">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <h2 class="text-xl font-bold text-gray-800 mb-2">Operating System</h2>
                                    <span class="text-sm text-gray-500">Due: Nov 14, 2020</span>
                                </div>
                                <p class="text-gray-600 mb-4">Learn the basic operating system abstractions, mechanisms, and
                                    their implementations.</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-blue-300"></i>
                                        </div>
                                        <span class="text-gray-700">Created by <span class="font-medium">Mark
                                                Lee</span></span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-blue-300 h-2 rounded-full" style="width: 75%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600">75%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="ml-6 bg-blue-50 text-blue-700 px-4 py-2 rounded-lg self-start">
                                <span class="font-medium">In Progress</span>
                            </div>
                        </div>
                    </div>

                    <!-- Curso 2: Artificial Intelligence -->
                    <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4 border-lime-200">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <h2 class="text-xl font-bold text-gray-800 mb-2">Artificial Intelligence</h2>
                                    <span class="text-sm text-gray-500">Completed: Nov 9, 2020</span>
                                </div>
                                <p class="text-gray-600 mb-4">Intelligence demonstrated by machines, unlike the natural
                                    intelligence displayed by humans and animals.</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div
                                            class="h-8 w-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-700">Created by <span class="font-medium">Jung
                                                Jaeyhun</span></span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: 100%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600">100%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="ml-6 bg-green-50 text-green-700 px-4 py-2 rounded-lg self-start">
                                <span class="font-medium">Completed</span>
                            </div>
                        </div>
                    </div>

                    <!-- Curso 3: Software Engineering -->
                    <div class="course-card bg-white rounded-xl shadow-md p-6 mb-6 border-l-4 border-purple-500">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <h2 class="text-xl font-bold text-gray-800 mb-2">Software Engineering</h2>
                                    <span class="text-sm text-gray-500">Starts: Dec 1, 2020</span>
                                </div>
                                <p class="text-gray-600 mb-4">Learn detailed engineering approaches to the design,
                                    development and maintenance of software.</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div
                                            class="h-8 w-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-purple-600"></i>
                                        </div>
                                        <span class="text-gray-700">Created by <span class="font-medium">Kim
                                                Taeyeong</span></span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: 0%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600">0%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="ml-6 bg-purple-50 text-purple-700 px-4 py-2 rounded-lg self-start">
                                <span class="font-medium">Not Started</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar derecha -->
                <div class="lg:w-1/3">
                    <!-- Calendario Nov 2020 -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800">November 2020</h3>
                            <div class="flex space-x-2">
                                <button class="p-2 rounded-full hover:bg-gray-100">
                                    <i class="fas fa-chevron-left text-gray-500"></i>
                                </button>
                                <button class="p-2 rounded-full hover:bg-gray-100">
                                    <i class="fas fa-chevron-right text-gray-500"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Días de la semana -->
                        <div class="grid grid-cols-7 gap-1 mb-2">
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Mon</div>
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Tue</div>
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Wed</div>
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Thu</div>
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Fri</div>
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Sat</div>
                            <div class="text-center font-medium text-gray-500 text-sm py-1">Sun</div>
                        </div>

                        <!-- Días del calendario -->
                        <div class="grid grid-cols-7 gap-1">
                            <!-- Semana 1 -->
                            <div class="calendar-day empty text-center py-2"></div>
                            <div class="calendar-day text-center py-2">1</div>
                            <div class="calendar-day text-center py-2">2</div>
                            <div class="calendar-day text-center py-2">3</div>
                            <div class="calendar-day text-center py-2">4</div>
                            <div class="calendar-day text-center py-2">5</div>
                            <div class="calendar-day text-center py-2">6</div>

                            <!-- Semana 2 -->
                            <div class="calendar-day text-center py-2">7</div>
                            <div class="calendar-day text-center py-2">8</div>
                            <div class="calendar-day text-center py-2 font-medium text-blue-300 bg-blue-50 rounded-lg">9
                            </div>
                            <div class="calendar-day text-center py-2">10</div>
                            <div class="calendar-day text-center py-2">11</div>
                            <div class="calendar-day text-center py-2">12</div>
                            <div class="calendar-day text-center py-2">13</div>

                            <!-- Semana 3 -->
                            <div class="calendar-day text-center py-2 font-medium text-blue-300 bg-blue-50 rounded-lg">14
                            </div>
                            <div class="calendar-day text-center py-2">15</div>
                            <div class="calendar-day text-center py-2">16</div>
                            <div class="calendar-day text-center py-2">17</div>
                            <div class="calendar-day text-center py-2">18</div>
                            <div class="calendar-day text-center py-2">19</div>
                            <div class="calendar-day text-center py-2">20</div>

                            <!-- Semana 4 -->
                            <div class="calendar-day text-center py-2">21</div>
                            <div class="calendar-day text-center py-2">22</div>
                            <div class="calendar-day text-center py-2">23</div>
                            <div class="calendar-day text-center py-2">24</div>
                            <div class="calendar-day text-center py-2">25</div>
                            <div class="calendar-day text-center py-2">26</div>
                            <div class="calendar-day text-center py-2">27</div>

                            <!-- Semana 5 -->
                            <div class="calendar-day text-center py-2">28</div>
                            <div class="calendar-day text-center py-2">29</div>
                            <div class="calendar-day text-center py-2">30</div>
                            <div class="calendar-day empty text-center py-2"></div>
                            <div class="calendar-day empty text-center py-2"></div>
                            <div class="calendar-day empty text-center py-2"></div>
                            <div class="calendar-day empty text-center py-2"></div>
                        </div>

                        <!-- Leyenda del calendario -->
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <div class="flex items-center">
                                <div class="h-3 w-3 rounded-full bg-blue-800 mr-2"></div>
                                <span class="text-sm text-gray-600">Deadline / Important date</span>
                            </div>
                        </div>
                    </div>

                    <!-- Usuarios en línea -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800">Online Users</h3>
                            <button class="text-blue-300 font-medium hover:text-blue-800 text-sm flex items-center">
                                <span>See all</span>
                                <i class="fas fa-chevron-right ml-1 text-xs"></i>
                            </button>
                        </div>

                        <!-- Lista de usuarios -->
                        <div class="space-y-4">
                            <!-- Usuario 1 -->
                            <div class="online-user flex items-center p-3">
                                <div class="relative mr-3">
                                    <img class="h-10 w-10 rounded-full object-cover"
                                        src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80"
                                        alt="Maren Maureen">
                                    <span
                                        class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-lime-200 ring-2 ring-white"></span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Maren Maureen</h4>
                                    <p class="text-sm text-gray-500">ID: 109482001</p>
                                </div>
                            </div>

                            <!-- Usuario 2 -->
                            <div class="online-user flex items-center p-3">
                                <div class="relative mr-3">
                                    <img class="h-10 w-10 rounded-full object-cover"
                                        src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80"
                                        alt="Jennifer Jane">
                                    <span
                                        class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-lime-200 ring-2 ring-white"></span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Jennifer Jane</h4>
                                    <p class="text-sm text-gray-500">ID: 1094672000</p>
                                </div>
                            </div>

                            <!-- Usuario 3 -->
                            <div class="online-user flex items-center p-3">
                                <div class="relative mr-3">
                                    <img class="h-10 w-10 rounded-full object-cover"
                                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80"
                                        alt="Ryan Herwinds">
                                    <span
                                        class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-lime-200 ring-2 ring-white"></span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Ryan Herwinds</h4>
                                    <p class="text-sm text-gray-500">ID: 1094342003</p>
                                </div>
                            </div>

                            <!-- Usuario 4 -->
                            <div class="online-user flex items-center p-3">
                                <div class="relative mr-3">
                                    <img class="h-10 w-10 rounded-full object-cover"
                                        src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80"
                                        alt="Kierra Culhane">
                                    <span
                                        class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-lime-200 ring-2 ring-white"></span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Kierra Culhane</h4>
                                    <p class="text-sm text-gray-500">ID: 1094682002</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    let map;
                    let userMarker;
                    let routeControl;
                    const utjCoords = [20.678042711536982, -103.34192701873553];



                    function initMap() {
                        map = L.map('map').setView(utjCoords, 13);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap'
                        }).addTo(map);


                        L.marker(utjCoords)
                            .addTo(map)
                            .bindPopup('<b>UTJ | CIUDAD CREATIVA DIGITAL</b>')
                            .openPopup();
                    }


                    function getMyLocation() {

                        navigator.geolocation.getCurrentPosition(

                            function(position) {
                                const lat = position.coords.latitude;
                                const lng = position.coords.longitude;

                                map.setView([lat, lng], 14);


                                if (userMarker) {
                                    map.removeLayer(userMarker);
                                }

                                userMarker = L.marker([lat, lng], {
                                        icon: L.divIcon({
                                            className: '',
                                            html: `<div style="
                                                    width: 26px;
                                                     height: 26px;
                                                     background: red;
                                                    border: 4px solid white;
                                                    border-radius: 50%;
                                                    box-shadow: 0 0 8px rgba(0,0,0,0.5);
                                                    "></div>`,
                                            iconSize: [26, 26],
                                            iconAnchor: [13, 13]
                                        })
                                    }).addTo(map)
                                    .bindPopup('Tu ubicación')
                                    .openPopup();



                                if (routeControl) {
                                    map.removeControl(routeControl);
                                }


                                routeControl = L.Routing.control({
                                    waypoints: [
                                        L.latLng(lat, lng),
                                        L.latLng(utjCoords[0], utjCoords[1])
                                    ],
                                    routeWhileDragging: false,
                                    draggableWaypoints: false,
                                    addWaypoints: false,
                                    show: false,
                                    lineOptions: {
                                        styles: [{
                                            color: '#2563EB',
                                            weight: 5
                                        }]
                                    },
                                    createMarker: function() {
                                        return null;
                                    }
                                }).addTo(map);

                                ;
                            },

                            function(error) {
                                status.innerHTML = 'No se pudo obtener tu ubicación';
                            },

                            {
                                enableHighAccuracy: true,
                                timeout: 10000
                            }
                        );
                    }


                    function centerToUTJ() {
                        map.setView(utjCoords, 15);

                    }


                    document.addEventListener('DOMContentLoaded', function() {
                        initMap();


                    });
                </script>

            @endsection
