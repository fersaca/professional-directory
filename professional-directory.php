<?php
/*
Plugin Name: Professional Directory
Description: Permite registrar y gestionar una lista de profesionales con perfiles aprobados por el administrador.
Version: 1.0
Author: Tu Nombre
*/

// Evitar acceso directo
if (!defined('ABSPATH')) exit;

// Definir constantes
define('PD_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Incluir archivos necesarios
require_once PD_PLUGIN_DIR . 'includes/database.php';
require_once PD_PLUGIN_DIR . 'includes/shortcodes.php';
require_once PD_PLUGIN_DIR . 'includes/admin-menu.php';
require_once PD_PLUGIN_DIR . 'includes/form-handler.php';
require_once PD_PLUGIN_DIR . 'includes/contact-handler.php';
require_once PD_PLUGIN_DIR . 'includes/email-notifications.php';

// Activar plugin: crear tabla en la base de datos
register_activation_hook(__FILE__, 'pd_create_database_table');

// Registrar y encolar scripts del plugin
function pd_enqueue_scripts() {
    wp_enqueue_script(
        'pd-contact-button',
        plugins_url('assets/js/contact-button.js', __FILE__),
        array('jquery'),
        '1.0',
        true
    );

    // Pasar datos al script de JavaScript
    wp_localize_script('pd-contact-button', 'pdData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
    ));
}
add_action('wp_enqueue_scripts', 'pd_enqueue_scripts');

// Comprobar si el usuario esta logueado
function pd_check_user_logged_in() {
    ob_clean(); // Limpia cualquier salida previa
    
    // Verificar si el usuario tiene una sesión activa
    $is_logged_in = is_user_logged_in();
    
    // Responder con JSON limpio
    wp_send_json(['is_logged_in' => $is_logged_in]);
    die();
}
add_action('wp_ajax_pd_check_user_logged_in', 'pd_check_user_logged_in');
add_action('wp_ajax_nopriv_pd_check_user_logged_in', 'pd_check_user_logged_in');