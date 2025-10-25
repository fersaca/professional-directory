<?php 
// Crear menú de administración para gestionar registros
function pd_register_admin_menu() {
    add_menu_page(
        'Gestión de Profesionales',
        'Profesionales',
        'manage_options',
        'pd-professionals',
        'pd_admin_page_content',
        'dashicons-id',
        26
    );
}
add_action('admin_menu', 'pd_register_admin_menu');

// Contenido de la página del administrador
function pd_admin_page_content() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'professionals';

    // Procesar acciones (aprobar, pausar o eliminar) antes de cargar los datos
    if (isset($_GET['approve_id'])) {
        $wpdb->update($table_name, ['approved' => 1], ['id' => intval($_GET['approve_id'])]);
        echo '<script>
            setTimeout(function() {
                window.location.href = "' . admin_url('admin.php?page=pd-professionals') . '";
            }, 2000);
        </script>';
        echo '<p>El profesional ha sido aprobado. Redirigiendo...</p>';
        exit;
    }

    if (isset($_GET['pause_id'])) {
        $wpdb->update($table_name, ['approved' => 0], ['id' => intval($_GET['pause_id'])]);
        echo '<script>
            setTimeout(function() {
                window.location.href = "' . admin_url('admin.php?page=pd-professionals') . '";
            }, 2000);
        </script>';
        echo '<p>El profesional ha sido pausado. Redirigiendo...</p>';
        exit;
    }

    if (isset($_GET['delete_id'])) {
        $wpdb->delete($table_name, ['id' => intval($_GET['delete_id'])]);
        echo '<script>
            setTimeout(function() {
                window.location.href = "' . admin_url('admin.php?page=pd-professionals') . '";
            }, 2000);
        </script>';
        echo '<p>El profesional ha sido eliminado. Redirigiendo...</p>';
        exit;
    }

    if (isset($_POST['update_professional'])) {
        // Procesar actualización de profesional
        $data = [
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'biography' => sanitize_textarea_field($_POST['biography']),
            'service_mode' => sanitize_text_field($_POST['service_mode']),
            'province' => sanitize_text_field($_POST['province']),
            'city' => sanitize_text_field($_POST['city']),
            'psychology_area' => sanitize_text_field($_POST['psychology_area']),
            'position' => intval($_POST['position']), // Guardar la posición
        ];

        // Manejar subida de nuevos archivos
        if (!empty($_FILES['profile_image']['name'])) {
            $profile_image = wp_upload_bits($_FILES['profile_image']['name'], null, file_get_contents($_FILES['profile_image']['tmp_name']));
            if (empty($profile_image['error'])) {
                $data['profile_image'] = $profile_image['url'];
            }
        }

        $uploaded_documents = [];
        foreach (['dni', 'matricula', 'titulo'] as $doc_type) {
            if (!empty($_FILES[$doc_type]['name'][0])) {
                foreach ($_FILES[$doc_type]['name'] as $key => $value) {
                    if (!empty($_FILES[$doc_type]['tmp_name'][$key])) {
                        $upload = wp_upload_bits($_FILES[$doc_type]['name'][$key], null, file_get_contents($_FILES[$doc_type]['tmp_name'][$key]));
                        if (empty($upload['error'])) {
                            $uploaded_documents[$doc_type][] = $upload['url'];
                        }
                    }
                }
            }
        }

        if (!empty($uploaded_documents)) {
            $data['documents'] = maybe_serialize($uploaded_documents);
        }

        $where = ['id' => intval($_POST['pro_id'])];

        $updated = $wpdb->update($table_name, $data, $where);

        if ($updated !== false) {
            echo '<p>Profesional actualizado correctamente.</p>';
        } else {
            echo '<p>Error al actualizar el profesional.</p>';
        }
    }

    // Mostrar formulario de edición si se selecciona
    if (isset($_GET['edit_id'])) {
        $pro = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", intval($_GET['edit_id'])));
        if ($pro) {
            ?>
            <div class="wrap">
                <h1>Editar Profesional</h1>
                <form method="post" action="" enctype="multipart/form-data">
                    <input type="hidden" name="pro_id" value="<?php echo esc_attr($pro->id); ?>">
                    <label>Nombre:</label>
                    <input type="text" name="first_name" value="<?php echo esc_attr($pro->first_name); ?>" required><br>
                    <label>Apellido:</label>
                    <input type="text" name="last_name" value="<?php echo esc_attr($pro->last_name); ?>" required><br>
                    <label>Correo:</label>
                    <input type="email" name="email" value="<?php echo esc_attr($pro->email); ?>" required><br>
                    <label>Teléfono:</label>
                    <input type="text" name="phone" value="<?php echo esc_attr($pro->phone); ?>" required><br>
                    <label>Biografía:</label>
                    <textarea name="biography" required><?php echo esc_textarea($pro->biography); ?></textarea><br>
                    <label>Modo de servicio:</label>
                    <select name="service_mode" required>
                        <option value="Presencial" <?php selected($pro->service_mode, 'Presencial'); ?>>Presencial</option>
                        <option value="Virtual" <?php selected($pro->service_mode, 'Virtual'); ?>>Virtual</option>
                    </select><br>
                    <label>Provincia:</label>
                    <input type="text" name="province" value="<?php echo esc_attr($pro->province); ?>"><br>
                    <label>Ciudad:</label>
                    <input type="text" name="city" value="<?php echo esc_attr($pro->city); ?>"><br>
                    <label>Área de Psicología:</label>
                    <input type="text" name="psychology_area" value="<?php echo esc_attr($pro->psychology_area); ?>" required><br>

                    <label>Imagen de Perfil (dejar vacío para no cambiar):</label>
                    <input type="file" name="profile_image"><br>

                    <label>Subir DNI (dejar vacío para no cambiar):</label>
                    <input type="file" name="dni[]" multiple><br>

                    <label>Subir Matrícula (dejar vacío para no cambiar):</label>
                    <input type="file" name="matricula[]" multiple><br>

                    <label>Subir Título (dejar vacío para no cambiar):</label>
                    <input type="file" name="titulo[]" multiple><br>
                    
                    <label>Posición en la lista:</label>
                    <input type="number" name="position" value="<?php echo esc_attr($pro->position); ?>" required><br>

                    <button type="submit" name="update_professional" class="button button-primary">Actualizar</button>
                </form>
                <a href="<?php echo admin_url('admin.php?page=pd-professionals'); ?>" class="button">Volver</a>
            </div>
            <?php
        } else {
            echo '<p>Profesional no encontrado.</p>';
        }
        return;
    }

    // Procesar búsquedas y filtros
    $search_query = isset($_GET['search_query']) ? sanitize_text_field($_GET['search_query']) : '';
    $filter_status = isset($_GET['filter_status']) ? sanitize_text_field($_GET['filter_status']) : '';

    // Construir consulta dinámica
    $where_clause = '1=1';
    if (!empty($search_query)) {
        $where_clause .= $wpdb->prepare(
            " AND (first_name LIKE %s OR last_name LIKE %s OR email LIKE %s)",
            "%{$search_query}%", "%{$search_query}%", "%{$search_query}%"
        );
    }
    if ($filter_status === 'approved') {
        $where_clause .= " AND approved = 1";
    } elseif ($filter_status === 'pending') {
        $where_clause .= " AND approved = 0";
    }

    // Obtener los profesionales después de procesar las acciones
    $professionals = $wpdb->get_results("SELECT * FROM $table_name WHERE $where_clause ORDER BY approved ASC, id DESC");

    echo '<div class="wrap">';
    echo '<h1>Gestión de Profesionales</h1>';

    // Formulario de búsqueda y filtros
    echo '<form method="get" action="">';
    echo '<input type="hidden" name="page" value="pd-professionals">';
    echo '<input type="text" name="search_query" placeholder="Buscar por nombre, apellido o correo" value="' . esc_attr($search_query) . '">';
    echo '<select name="filter_status">';
    echo '<option value="">Todos</option>';
    echo '<option value="approved" ' . selected($filter_status, 'approved', false) . '>Aprobados</option>';
    echo '<option value="pending" ' . selected($filter_status, 'pending', false) . '>Pendientes</option>';
    echo '</select>';
    echo '<button type="submit" class="button">Filtrar</button>';
    echo '</form>';

    if (!empty($professionals)) {
        echo '<table class="widefat fixed">';
        echo '<thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
              </thead>';
        echo '<tbody>';
        
        foreach ($professionals as $pro) {
            $status = $pro->approved ? 'Aprobado' : 'Pendiente';
            echo '<tr>';
            echo '<td>' . esc_html($pro->first_name) . '</td>';
            echo '<td>' . esc_html($pro->last_name) . '</td>';
            echo '<td>' . esc_html($pro->email) . '</td>';
            echo '<td>' . esc_html($pro->phone) . '</td>';
            echo '<td>' . $status . '</td>';
            echo '<td>
                    <a href="?page=pd-professionals&view_id=' . $pro->id . '" class="button">Información</a> ';
            if (!$pro->approved) {
                echo '<a href="?page=pd-professionals&approve_id=' . $pro->id . '" class="button button-primary">Aprobar</a> ';
            } else {
                echo '<a href="?page=pd-professionals&pause_id=' . $pro->id . '" class="button button-warning">Pausar</a> ';
            }
            echo '<a href="?page=pd-professionals&edit_id=' . $pro->id . '" class="button">Editar</a>
                  <a href="?page=pd-professionals&delete_id=' . $pro->id . '" class="button button-secondary">Eliminar</a>
                  </td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<p>No se encontraron resultados.</p>';
    }
    echo '</div>';


// Ver perfil del profesional
if (isset($_GET['view_id'])) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'professionals';
    
    $pro = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", intval($_GET['view_id'])));
    if ($pro) {
        echo '<div class="wrap">';
        echo '<h1>Perfil del Profesional</h1>';
        echo '<p><strong>Nombre:</strong> ' . esc_html($pro->first_name) . '</p>';
        echo '<p><strong>Apellido:</strong> ' . esc_html($pro->last_name) . '</p>';
        echo '<p><strong>Correo:</strong> ' . esc_html($pro->email) . '</p>';
        echo '<p><strong>Teléfono:</strong> ' . esc_html($pro->phone) . '</p>';
        echo '<p><strong>Biografía:</strong> ' . esc_html($pro->biography) . '</p>';
        echo '<p><strong>Modo de servicio:</strong> ' . esc_html($pro->service_mode) . '</p>';
        echo '<p><strong>Provincia:</strong> ' . esc_html($pro->province ? $pro->province : 'No especificado') . '</p>';
        echo '<p><strong>Ciudad:</strong> ' . esc_html($pro->city ? $pro->city : 'No especificado') . '</p>';
        echo '<p><strong>Área de psicología:</strong> ' . esc_html($pro->psychology_area) . '</p>';
        
        if (!empty($pro->profile_image)) {
            echo '<p><strong>Imagen de Perfil:</strong><br><img src="' . esc_url($pro->profile_image) . '" width="150" height="150"></p>';
        }

        // Recuperar y mostrar documentos
        $documents = maybe_unserialize($pro->documents);

        if (!empty($documents) && is_array($documents)) {
            echo '<p><strong>Documentos adjuntos:</strong></p><ul>';
            foreach ($documents as $key => $doc) {
                if (is_array($doc)) {
                    foreach ($doc as $sub_doc) {
                        echo '<li><a href="' . esc_url($sub_doc) . '" target="_blank" class="button">Ver ' . esc_html(ucfirst($key)) . '</a></li>';
                    }
                } else {
                    echo '<li><a href="' . esc_url($doc) . '" target="_blank" class="button">Ver ' . esc_html(ucfirst($key)) . '</a></li>';
                }
            }
            echo '</ul>';
        } else {
            echo '<p><strong>Documentos adjuntos:</strong> No hay documentos disponibles.</p>';
        }

        echo '<a href="' . admin_url('admin.php?page=pd-professionals') . '" class="button">Volver</a>';
        echo '</div>';
    } else {
        echo '<p>No se encontró el profesional.</p>';
    }
    exit;
}

}
