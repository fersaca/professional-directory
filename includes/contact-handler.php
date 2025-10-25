<?php
// Enviar el correo de contacto al administrador y al profesional escogido
function pd_send_contact_email() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_send_json_error(['message' => 'Método no permitido']);
        return;
    }

    if (!isset($_POST['action']) || $_POST['action'] !== 'pd_send_contact_email') {
        wp_send_json_error(['message' => 'Acción no válida']);
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'professionals';

    $professional_id = isset($_POST['professional_id']) ? intval($_POST['professional_id']) : 0;
    $full_name = isset($_POST['full_name']) ? sanitize_text_field($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';

    if (!$professional_id || empty($full_name) || empty($email) || empty($phone)) {
        wp_send_json_error(['message' => 'Todos los campos son obligatorios.']);
        return;
    }

    $professional = $wpdb->get_row($wpdb->prepare("SELECT first_name, last_name, email FROM $table_name WHERE id = %d", $professional_id));

    if (!$professional) {
        wp_send_json_error(['message' => 'No se encontraron los datos del profesional.']);
        return;
    }

    $message = "
        Decires Psicologia,

        Se ha solicitado contacto con el profesional:
        {$professional->first_name} {$professional->last_name}

        Información del solicitante:
        - Nombre: {$full_name}
        - Correo: {$email}
        - Teléfono: {$phone}

        Saludos cordiales.
    ";

    $to = implode(',', ['decirespsicologia@gmail.com', $professional->email, $email]);
    $subject = 'Solicitud de contacto';
    $headers = [
        'From: Decires-Psicologia <sitio-web@decires-psicologia.proyectoveoveo.com.ar>',
        'Content-Type: text/plain; charset=UTF-8'
    ];

    $mail_result = wp_mail($to, $subject, $message, $headers);

    if (!$mail_result) {
        global $phpmailer;
        $error_message = isset($phpmailer) && !empty($phpmailer->ErrorInfo) ? $phpmailer->ErrorInfo : 'Error desconocido.';
        wp_send_json_error(['message' => 'Error al enviar el correo.', 'error_detail' => $error_message]);
    } else {
        wp_send_json_success(['redirect_url' => site_url('/pagina-de-contacto-realizado/')]);
    }
}
add_action('wp_ajax_nopriv_pd_send_contact_email', 'pd_send_contact_email');
add_action('wp_ajax_pd_send_contact_email', 'pd_send_contact_email');
