<?php
// Crear tabla personalizada con los nuevos campos
function pd_create_database_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'professionals';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id INT NOT NULL AUTO_INCREMENT,
        profile_image VARCHAR(255),
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        biography TEXT NOT NULL,
        service_mode VARCHAR(20) NOT NULL,
        province VARCHAR(50) NULL,
        city VARCHAR(50) NULL,
        psychology_area VARCHAR(100) NOT NULL,
        documents LONGTEXT NULL,
        position INT NOT NULL DEFAULT 0, -- Nuevo campo para la posición
        approved TINYINT(1) DEFAULT 0,
        PRIMARY KEY (id)
    ) $charset_collate;";


    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
