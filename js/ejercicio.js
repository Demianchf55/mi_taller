// =================================================================
// 1. MOSTRAR MENSAJES O ALERTAS
// =================================================================

// Muestra un saludo al cargar la página.
window.onload = function() {
    alert("¡Bienvenido/a a la página de ejercicios de JavaScript!");
};

// =================================================================
// 3. FECHA Y HORA (Tiempo Real)
// =================================================================

function updateClock() {
    const now = new Date();
    const formattedTime = now.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    const formattedDate = now.toLocaleDateString('es-ES', { year: 'numeric', month: 'long', day: 'numeric' });
    
    document.getElementById('current-time').textContent = `Fecha: ${formattedDate} | Hora: ${formattedTime}`;
}

// Inicia la actualización del reloj cada segundo (1000ms)
updateClock();
setInterval(updateClock, 1000);


// =================================================================
// 2 & 7. VALIDACIÓN DE FORMULARIOS Y RESUMEN
// =================================================================

document.getElementById('contact-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Evita el envío por defecto

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();
    let isValid = true;
    
    // Función de utilidad para mostrar errores
    const showError = (fieldId, message) => {
        document.getElementById(`error-${fieldId}`).textContent = message;
        document.getElementById(fieldId).style.borderColor = 'red';
    };
    
    // Función de utilidad para ocultar errores
    const hideError = (fieldId) => {
        document.getElementById(`error-${fieldId}`).textContent = '';
        document.getElementById(fieldId).style.borderColor = '#ccc';
    };

    // Validación 1: Campo Nombre no vacío
    if (name === '') {
        showError('name', 'El nombre no puede estar vacío.');
        isValid = false;
    } else {
        hideError('name');
    }

    // Validación 2: Formato de Correo Electrónico
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === '') {
        showError('email', 'El correo electrónico no puede estar vacío.');
        isValid = false;
    } else if (!emailPattern.test(email)) {
        showError('email', 'Formato de correo electrónico inválido.');
        isValid = false;
    } else {
        hideError('email');
    }
    
    // Validación 3: Campo Mensaje no vacío
    if (message === '') {
        showError('message', 'El mensaje no puede estar vacío.');
        isValid = false;
    } else {
        hideError('message');
    }

    // 7. Mostrar Resumen al validar
    if (isValid) {
        // Oculta el formulario y muestra el resumen
        document.getElementById('contact-form').style.display = 'none';
        document.getElementById('resumen-datos').style.display = 'block';

        // Llena el resumen con los datos capturados
        document.getElementById('summary-name').textContent = name;
        document.getElementById('summary-email').textContent = email;
        document.getElementById('summary-message').textContent = message;
    }
});

// Botón para simular el envío final después del resumen
document.getElementById('send-btn').addEventListener('click', function() {
    alert('¡Formulario enviado con éxito!');
    // Aquí iría el código para enviar los datos al servidor.
    // Simulación: Recargar la página o limpiar el formulario
    window.location.reload(); 
});


// =================================================================
// 4. MENÚS INTERACTIVOS (Acordeón)
// =================================================================

const accordionHeaders = document.querySelectorAll('.acordeon-header');

accordionHeaders.forEach(header => {
    header.addEventListener('click', function() {
        // Obtiene el panel (contenido) siguiente al botón
        const content = this.nextElementSibling;
        
        // Cierra el panel si ya está abierto
        if (content.style.maxHeight) {
            content.style.maxHeight = null;
        } else {
            // Cierra todos los demás paneles antes de abrir el actual
            document.querySelectorAll('.acordeon-content').forEach(otherContent => {
                if (otherContent !== content) {
                    otherContent.style.maxHeight = null;
                }
            });
            // Abre el panel actual (ajusta la altura al scroll del contenido)
            content.style.maxHeight = content.scrollHeight + "px";
        }
    });
});


// =================================================================
// 5. GALERÍA DE IMÁGENES
// =================================================================

const mainImage = document.getElementById('main-image');
const thumbnails = Array.from(document.querySelectorAll('.thumbnails img'));
const prevBtn = document.getElementById('prev-btn');
const nextBtn = document.getElementById('next-btn');
let currentIndex = 0;

// Función para actualizar la imagen principal
function updateImage(index) {
    const fullUrl = thumbnails[index].getAttribute('data-full');
    mainImage.src = fullUrl;
    currentIndex = index;
}

// 5b. Mostrar una imagen ampliada al hacer clic sobre una miniatura
thumbnails.forEach((thumb, index) => {
    thumb.addEventListener('click', () => {
        updateImage(index);
    });
});

// 5a. Botón para pasar a la siguiente imagen
nextBtn.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % thumbnails.length;
    updateImage(currentIndex);
});

// 5a. Botón para pasar a la anterior imagen
prevBtn.addEventListener('click', () => {
    // La fórmula asegura que el índice siempre sea positivo o cero
    currentIndex = (currentIndex - 1 + thumbnails.length) % thumbnails.length;
    updateImage(currentIndex);
});


// =================================================================
// 6. CAMBIAR EL TEMA DE LA PÁGINA (Modo Oscuro)
// =================================================================

const themeToggle = document.getElementById('theme-toggle');

themeToggle.addEventListener('change', () => {
    document.body.classList.toggle('dark-mode');
    
    // Opcional: Guardar la preferencia en el almacenamiento local
    if (document.body.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
});

// Aplicar el tema guardado al cargar la página
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    themeToggle.checked = true;
}