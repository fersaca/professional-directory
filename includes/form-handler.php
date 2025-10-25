<?php
// Manejar el envío del formulario con los nuevos campos vía AJAX
function pd_handle_form_submission() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_send_json_error(['message' => 'Método no permitido']);
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'professionals';

    // Validar los campos requeridos
    $required_fields = ['first_name', 'last_name', 'email', 'phone', 'biography', 'service_mode'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            wp_send_json_error(['message' => "El campo {$field} es obligatorio."]);
            return;
        }
    }

    // Validar archivos
    if (empty($_FILES['profile_image']['name'])) {
        wp_send_json_error(['message' => 'Debe subir una imagen de perfil.']);
        return;
    }
    if (empty($_FILES['dni']['name'][0]) || empty($_FILES['matricula']['name'][0]) || empty($_FILES['titulo']['name'][0])) {
        wp_send_json_error(['message' => 'Debe subir todos los documentos requeridos.']);
        return;
    }

    // Procesar la imagen de perfil
    $profile_image = wp_upload_bits($_FILES['profile_image']['name'], null, file_get_contents($_FILES['profile_image']['tmp_name']));
    if (!empty($profile_image['error'])) {
        wp_send_json_error(['message' => 'Error al subir la imagen de perfil: ' . $profile_image['error']]);
        return;
    }

    // Procesar documentos
    $uploaded_documents = [];
    foreach (['dni', 'matricula', 'titulo'] as $doc_type) {
        foreach ($_FILES[$doc_type]['name'] as $key => $value) {
            if (!empty($_FILES[$doc_type]['tmp_name'][$key])) {
                $upload = wp_upload_bits($_FILES[$doc_type]['name'][$key], null, file_get_contents($_FILES[$doc_type]['tmp_name'][$key]));
                if (!empty($upload['error'])) {
                    wp_send_json_error(['message' => 'Error al subir los documentos: ' . $upload['error']]);
                    return;
                }
                $uploaded_documents[$doc_type][] = $upload['url'];
            }
        }
    }

    // Preparar datos para la inserción
    if ($_POST['service_mode'] === 'Virtual') {
    $province = 'Virtual';
    $city = 'Virtual';
    } else {
    $province = !empty($_POST['province']) ? sanitize_text_field($_POST['province']) : 'N/A';
    $city = !empty($_POST['city']) ? sanitize_text_field($_POST['city']) : 'N/A';
    }

    $data = [
    'profile_image' => $profile_image['url'],
    'first_name' => sanitize_text_field($_POST['first_name']),
    'last_name' => sanitize_text_field($_POST['last_name']),
    'email' => sanitize_email($_POST['email']),
    'phone' => sanitize_text_field($_POST['phone']),
    'biography' => sanitize_textarea_field($_POST['biography']),
    'service_mode' => sanitize_text_field($_POST['service_mode']),
    'province' => $province,
    'city' => $city,
    'psychology_area' => sanitize_text_field($_POST['psychology_area']),
    'documents' => maybe_serialize($uploaded_documents),
    'approved' => 0
    ];

    // Insertar datos en la base de datos
    $insert_result = $wpdb->insert($table_name, $data);

    if ($insert_result === false) {
        wp_send_json_error(['message' => 'Error al registrar en la base de datos.', 'db_error' => $wpdb->last_error, 'data' => $data]);
    } else {
        require_once PD_PLUGIN_DIR . 'includes/email-notifications.php';
        pd_send_registration_email($data);
        
        wp_send_json_success(['message' => 'Registro enviado correctamente. Debe esperar ser aprobado por el administrador. No te olvides de abonar tu membresia para ser dado de alta dentro del directorio de profesionales.']);
    }
}

add_action('wp_ajax_pd_handle_form_submission', 'pd_handle_form_submission');
add_action('wp_ajax_nopriv_pd_handle_form_submission', 'pd_handle_form_submission');
