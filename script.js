/**
 * Edwin Gallego | Portafolio Retro
 * script.js - Versión Multi-Página (MPA) con Diseño Responsivo
 */

window.addEventListener('DOMContentLoaded', () => {

    // --- 1. GESTIÓN DE ENLACES ACTIVOS (SEO & UX) ---
    const highlightActiveNav = () => {
        const navLinks = document.querySelectorAll('.nav-links a');
        const currentPath = window.location.pathname.split('/').pop() || 'index.html';

        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active-link');
                link.setAttribute('aria-current', 'page');
            } else {
                link.classList.remove('active-link');
                link.removeAttribute('aria-current');
            }
        });
    };

    // --- 2. CONTROL DEL MODO ACCESIBILIDAD (CRT) ---
    const setupA11yToggle = () => {
        const a11yButton = document.getElementById('a11y-toggle');
        const body = document.body;

        if (a11yButton) {
            const isReduced = localStorage.getItem('reduce-motion') === 'true';
            if (isReduced) {
                body.classList.add('reduce-motion');
                a11yButton.textContent = "Activar Efectos CRT";
                a11yButton.setAttribute('aria-pressed', 'true');
            }

            a11yButton.addEventListener('click', () => {
                const active = body.classList.toggle('reduce-motion');
                localStorage.setItem('reduce-motion', active);

                a11yButton.textContent = active ? "Activar Efectos CRT" : "Desactivar Efectos CRT";
                a11yButton.setAttribute('aria-pressed', active);
            });
        }
    };

    // --- 3. NAVEGACIÓN POR TECLADO (FLECHAS) ---
    const setupKeyboardNav = () => {
        const pages = ['index.html', 'about.html', 'portfolio.html', 'blog.html', 'tutorial.html', 'courses.html', 'contact.html'];

        window.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                const currentPath = window.location.pathname.split('/').pop() || 'index.html';
                let currentIndex = pages.indexOf(currentPath);

                if (e.key === 'ArrowRight') {
                    currentIndex = (currentIndex + 1) % pages.length;
                } else if (e.key === 'ArrowLeft') {
                    currentIndex = (currentIndex - 1 + pages.length) % pages.length;
                }

                window.location.href = pages[currentIndex];
            }
        });
    };

    // --- 4. LÓGICA DEL FORMULARIO DE CONTACTO (AJAX REAL) ---
    const setupContactForm = () => {
        const contactForm = document.getElementById('retro-contact-form');
        const formStatus = document.getElementById('form-status');

        if (contactForm && formStatus) {
            contactForm.addEventListener('submit', (e) => {
                e.preventDefault();

                formStatus.classList.remove('hidden');
                formStatus.style.color = "var(--primary-color)";
                formStatus.textContent = "> Enviando paquete de datos al servidor...";

                // Conversión de los inputs a pares clave-valor
                const formData = new FormData(contactForm);

                // Envío asíncrono hacia la infraestructura AJAX de WordPress
                fetch(wp_api.ajax_url, {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            formStatus.textContent = `> ${data.data.message}`;
                            formStatus.style.color = "var(--primary-color)"; // Mantiene el color base o secondary
                            contactForm.reset(); // Limpia la terminal
                        } else {
                            // Muestra el mensaje de error personalizado enviado desde PHP
                            formStatus.textContent = `> ${data.data.message}`;
                            formStatus.style.color = "var(--tertiary-color)"; // Tono de alerta/error
                        }

                        // Ocultar línea de comando de estado tras unos segundos
                        setTimeout(() => {
                            formStatus.classList.add('hidden');
                            formStatus.textContent = "";
                        }, 6000);
                    })
                    .catch(error => {
                        console.error("Fallo de red:", error);
                        formStatus.textContent = "> ERROR_DE_CONEXIÓN: No se pudo establecer enlace con el host.";
                        formStatus.style.color = "var(--tertiary-color)";
                    });
            });
        }
    };
    // --- 5. LÓGICA DEL MENÚ HAMBURGUESA (MÓVILES) ---
    const setupMobileMenu = () => {
        const menuToggle = document.getElementById('menu-toggle');
        const mainNav = document.getElementById('main-nav');

        if (menuToggle && mainNav) {
            menuToggle.addEventListener('click', () => {
                // Alterna la clase que muestra/oculta el menú
                const isOpen = mainNav.classList.toggle('is-open');

                // Actualiza la accesibilidad
                menuToggle.setAttribute('aria-expanded', isOpen);

                // Reinicia la animación CRT en el menú al abrirlo para que se vea consistente
                if (isOpen && !document.body.classList.contains('reduce-motion')) {
                    mainNav.style.animation = "none";
                    void mainNav.offsetWidth; // Fuerza al navegador a repintar (reflow)
                    mainNav.style.animation = "crtAnimation 100s linear infinite";
                }
            });
        }
    };
    // --- 6. CONTROL DEL TEMA (MODO CLARO / OSCURO) ---
    const setupThemeToggle = () => {
        const themeButton = document.getElementById('theme-toggle');
        const body = document.body;

        if (themeButton) {
            // 1. Revisar si el usuario ya había elegido el modo claro en otra página
            const isLightMode = localStorage.getItem('light-theme') === 'true';

            if (isLightMode) {
                body.classList.add('light-theme');
                themeButton.textContent = "Modo Oscuro";
            }

            // 2. Escuchar los clics en el botón
            themeButton.addEventListener('click', () => {
                // Alterna la clase y guarda el estado actual
                const active = body.classList.toggle('light-theme');
                localStorage.setItem('light-theme', active); // Guarda en la memoria del navegador

                // Actualiza el texto del botón
                themeButton.textContent = active ? "Modo Oscuro" : "Modo Claro";
            });
        }
    };
    // --- 7. CARGA DE CONTRIBUCIONES DE GITHUB ---
    const setupGitHubCalendar = () => {
        const calendarContainer = document.querySelector('.calendar-container');

        // Solo ejecutamos esto si estamos en la página del portafolio
        if (calendarContainer) {
            // Reemplaza "tu-usuario" por tu nombre de usuario real de GitHub
            GitHubCalendar(".calendar-container", "edwinmgallego ", {
                responsive: true,
                tooltips: true,
                global_stats: false // Ocultamos las estadísticas de texto para mantenerlo limpio
            }).then(() => {
                // Pequeño ajuste para borrar el texto de "Cargando..." una vez que termine
                const loadingText = calendarContainer.previousElementSibling;
                if (loadingText && loadingText.tagName === 'P') {
                    loadingText.textContent = "Matriz de contribuciones sincronizada. [OK]";
                }
            }).catch(e => {
                console.error("Error conectando con el nodo de GitHub:", e);
                calendarContainer.innerHTML = "<p class='alert'>ERROR_DE_CONEXIÓN: No se pudo obtener la matriz de datos.</p>";
            });
        }
    };

    // Al final de tu script.js, donde inicializas los demás módulos, agrega:
    // highlightActiveNav();
    // ...
    setupGitHubCalendar();

    // --- INICIALIZAR TODOS LOS MÓDULOS ---
    highlightActiveNav();
    setupA11yToggle();
    setupKeyboardNav();
    setupContactForm();
    setupMobileMenu();
    setupThemeToggle(); // ¡Nuevo módulo de Video Inverso activado!
    setupGitHubCalendar();
});