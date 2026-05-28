<?php
// 1. Activar el menú administrable
function edwin_retro_setup()
{
    add_theme_support('menus');

    register_nav_menus(array(
        'primary' => 'Menú Principal Retro'
    ));

    add_theme_support('title-tag'); // Permite que WP maneje el título de la pestaña
}
add_action('after_setup_theme', 'edwin_retro_setup');

// 2. Cargar tus estilos CSS y scripts JS
function edwin_retro_scripts()
{
    // Fuentes de Google y Github Calendar
    wp_enqueue_style('vt323-font', 'https://fonts.googleapis.com/css2?family=VT323&display=swap', array(), null);
    wp_enqueue_style('github-calendar-css', 'https://unpkg.com/github-calendar@latest/dist/github-calendar-responsive.css');

    // Tu hoja de estilos principal
    wp_enqueue_style('main-style', get_stylesheet_uri());

    // Scripts
    wp_enqueue_script('github-calendar-js', 'https://unpkg.com/github-calendar@latest/dist/github-calendar.min.js', array(), null, true);
    wp_enqueue_script('main-script', get_template_directory_uri() . '/script.js', array(), '1.0', true);
}

// 1. Pasar la URL del procesador AJAX al archivo Javascript de forma segura
function localizar_script_retro()
{
    wp_localize_script('main-script', 'wp_api', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'localizar_script_retro', 20);

// 2. Procesar el paquete de datos del formulario de contacto
// 2. Procesar el paquete de datos y guardarlo en la base de datos
function procesar_contacto_retro()
{
    // Verificar token de seguridad
    if (!isset($_POST['retro_nonce']) || !wp_verify_nonce($_POST['retro_nonce'], 'retro_contact_nonce')) {
        wp_send_json_error(array('message' => 'ERROR_SEGURIDAD: Token de sesión inválido.'));
    }

    // Sanitización estricta
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(array('message' => 'ERROR_DATOS: Estructura del paquete incompleta.'));
    }

    // --- NUEVO: Guardar en la base de datos de WordPress ---
    $post_id = wp_insert_post(array(
        'post_title' => 'De: ' . $name . ' [' . $email . ']',
        'post_content' => $message,
        'post_status' => 'publish',
        'post_type' => 'mensaje_retro', // Lo vincula al panel que acabamos de crear
    ));

    if (!$post_id) {
        wp_send_json_error(array('message' => 'ERROR_ESCRITURA: Fallo al registrar en la base de datos local.'));
    }

    // --- MANTENEMOS EL ENVÍO DE CORREO ---
    $to = get_option('admin_email');
    $subject = "====== [NODO_CENTRAL] Mensaje de terminal: $name ======";
    $body = "Paquete de datos entrante desde el portafolio web:\n\n";
    $body .= "Remitente: " . $name . "\n";
    $body .= "Identificación de Red: " . $email . "\n\n";
    $body .= "Contenido de Transmisión:\n" . $message . "\n\n";
    $body .= "====================================================\n";
    $body .= "Fin de la transferencia.";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );

    wp_mail($to, $subject, $body, $headers); // Envia el correo en segundo plano

    // Respuesta de éxito a la terminal
    wp_send_json_success(array('message' => 'TRANSMISIÓN EXITOSA. Mensaje almacenado en el nodo central.'));
}
// 1. Registrar un Custom Post Type para los mensajes de contacto
function registrar_cpt_mensajes_retro()
{
    $args = array(
        'labels' => array(
            'name' => 'Mensajes',
            'singular_name' => 'Mensaje',
            'menu_name' => 'Mensajes Terminal',
            'all_items' => 'Todos los Mensajes',
            'view_item' => 'Ver Mensaje',
            'search_items' => 'Buscar Mensajes',
            'not_found' => 'No hay mensajes en el sistema.',
            'not_found_in_trash' => 'No hay mensajes en la papelera.'
        ),
        'public' => false, // Oculto en el frontend
        'show_ui' => true,  // Visible en el backend
        'show_in_menu' => true,
        'menu_position' => 25,    // Aparecerá debajo de "Comentarios"
        'menu_icon' => 'dashicons-email-alt', // Ícono de sistema
        'supports' => array('title', 'editor'), // Título y cuerpo del mensaje
        'capability_type' => 'post',
        'capabilities' => array(
            'create_posts' => false, // Oculta el botón "Añadir nuevo" (los usuarios los crean, tú solo los lees)
        ),
        'map_meta_cap' => true
    );
    register_post_type('mensaje_retro', $args);
}
// 6. Añadir opciones al Personalizador de WordPress (Customizer)
function edwin_retro_customizer($wp_customize)
{
    // Crear una nueva sección en el personalizador
    $wp_customize->add_section('retro_social_links', array(
        'title' => 'Redes Sociales (Terminal)',
        'description' => 'Administra los enlaces directos del pie de página.',
        'priority' => 120, // Aparecerá más abajo en la lista
    ));

    // --- LinkedIn ---
    $wp_customize->add_setting('retro_linkedin_url', array(
        'default' => 'https://linkedin.com/in/',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('retro_linkedin_url', array(
        'label' => 'URL de LinkedIn',
        'section' => 'retro_social_links',
        'type' => 'url',
    ));

    // --- GitHub ---
    $wp_customize->add_setting('retro_github_url', array(
        'default' => 'https://github.com/edwinmgallego',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('retro_github_url', array(
        'label' => 'URL de GitHub',
        'section' => 'retro_social_links',
        'type' => 'url',
    ));

    // --- WhatsApp ---
    $wp_customize->add_setting('retro_whatsapp_url', array(
        'default' => 'https://wa.me/573178492226',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('retro_whatsapp_url', array(
        'label' => 'URL de WhatsApp (Ej: https://wa.me/...)',
        'section' => 'retro_social_links',
        'type' => 'url',
    ));
}
add_action('customize_register', 'edwin_retro_customizer');
add_action('init', 'registrar_cpt_mensajes_retro');
// Vincula la acción tanto para usuarios logueados como para visitantes generales (nopriv)
add_action('wp_ajax_enviar_mensaje_retro', 'procesar_contacto_retro');
add_action('wp_ajax_nopriv_enviar_mensaje_retro', 'procesar_contacto_retro');

add_action('wp_enqueue_scripts', 'edwin_retro_scripts');
?>