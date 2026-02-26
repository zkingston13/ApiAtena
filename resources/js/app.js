import './bootstrap';
  // Funcionalidad para colapsar/expandir el menú lateral
        const toggleSidebarBtn = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        
        toggleSidebarBtn.addEventListener('click', function() {
            sidebar.classList.toggle('sidebar-collapsed');
            
            // Cambiar el icono y texto del botón
            const icon = this.querySelector('i');
            const text = this.querySelector('span');
            
            if (sidebar.classList.contains('sidebar-collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
                text.textContent = 'Expand Menu';
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
                text.textContent = 'Collapse Menu';
            }
        });
        
        // Funcionalidad para los elementos del menú
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover la clase active de todos los elementos
                document.querySelectorAll('.menu-item').forEach(i => {
                    i.classList.remove('active');
                    i.classList.remove('border-blue-500');
                    i.classList.add('border-transparent');
                    
                    // Restaurar colores de iconos inactivos
                    const icon = i.querySelector('i');
                    if (!i.classList.contains('active')) {
                        icon.classList.remove('text-blue-600');
                        icon.classList.add('text-gray-500');
                    }
                });
                
                // Agregar la clase active al elemento clickeado
                this.classList.add('active');
                this.classList.add('border-blue-500');
                this.classList.remove('border-transparent');
                
                // Cambiar color del icono
                const icon = this.querySelector('i');
                icon.classList.remove('text-gray-500');
                icon.classList.add('text-blue-600');
                
                // Mostrar nombre de la página seleccionada
                const pageName = this.querySelector('.menu-text').textContent;
                console.log(`Navegando a: ${pageName}`);
            });
        });
        
        
        // Funcionalidad básica para los botones del calendario
        document.querySelectorAll('.calendar-day:not(.empty)').forEach(day => {
            day.addEventListener('click', function() {
                // Remover selección previa
                document.querySelectorAll('.calendar-day').forEach(d => {
                    d.classList.remove('bg-blue-800', 'text-white');
                });
                
                // Seleccionar el día clickeado
                this.classList.add('bg-blue-800', 'text-white', 'font-medium');
                this.classList.remove('text-blue-300', 'bg-blue-50');
                
                console.log('Día seleccionado:', this.textContent);
            });
        });
        
        // Simular fechas importantes (días 9 y 14)
        document.querySelectorAll('.calendar-day').forEach(day => {
            if(day.textContent === '9' || day.textContent === '14') {
                day.title = 'Fecha importante del curso';
            }
        });

        