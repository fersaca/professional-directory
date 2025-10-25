<?php

// Evitar acceso directo
if (!defined('ABSPATH')) exit;

// Función para enviar notificaciones por correo al registrarse un profesional
function pd_send_registration_email($professional) {
    // Definir destinatarios
    $admin_email = 'decirespsicologia@gmail.com';
    $user_email = $professional['email'];
    
    // Crear el mensaje
    $message = "\nDecires Psicologia,\n\nSe ha registrado correctamente el profesional: " .
               $professional['first_name'] . " " . $professional['last_name'] . "\n\n" .
               "Debe esperar ser aprobado por el administrador.\n\n" .
               "No te olvides de abonar tu membresía para ser dado de alta dentro del directorio de profesionales. " .
               "Contactar con: decirespsicologia@gmail.com - para contratar la membresía.\n";

    // Configurar el correo
    $to = implode(',', [$admin_email, $user_email]);
    $subject = 'Registro nuevo profesional';
    $headers = [
        'From: Decires-Psicologia <sitio-web@decires-psicologia.proyectoveoveo.com.ar>',
        'Content-Type: text/plain; charset=UTF-8'
    ];

    // Enviar correo
    wp_mail($to, $subject, $message, $headers);
}

?>
