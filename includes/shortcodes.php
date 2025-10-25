<?php
// Traer el diseño - registrar el archivo de estilos del plugin
function pd_enqueue_styles() {
    wp_enqueue_style('pd-styles', plugins_url('../assets/css/styles.css', __FILE__));
}
add_action('wp_enqueue_scripts', 'pd_enqueue_styles');

// Shortcode para el formulario de registro
function pd_registration_form_shortcode() 
{
    ob_start();
    ?>
    <form id="pd-registration-form" method="POST" enctype="multipart/form-data">
        <label>Imagen de Perfil:</label>
        <input type="file" name="profile_image" required><br>
        <label>Nombre:</label>
        <input type="text" name="first_name" required><br>
        <label>Apellido:</label>
        <input type="text" name="last_name" required><br>
        <label>Correo:</label>
        <input type="email" name="email" required><br>
        <label>Teléfono:</label>
        <input type="text" name="phone" required><br>
        <label>Área de la Psicología:</label>
        <input type="text" name="psychology_area" required><br>
        <label>Presentación:</label>
        <textarea name="biography" required></textarea><br>
        <label>Modalidad de Servicio:</label>
        <select name="service_mode" id="service_mode" required>
            <option value="" selected>Seleccionar Opción</option>
            <option value="Presencial">Presencial</option>
            <option value="Virtual">Virtual</option>
            <option value="VirtualYPresencial">Virtual y Presencial</option>
        </select><br>
        <div id="location_fields" style="display: none;">
            <label>Provincia:</label>
            <select name="province" id="province">
                <option value="" selected>Seleccionar Opción</option>
                <option value="CABA">Ciudad Autónoma de Buenos Aires</option>
                 <option value="Buenos Aires">Buenos Aires</option>
                 <option value="Catamarca">Catamarca</option>
                 <option value="Chaco">Chaco</option>
                 <option value="Chubut">Chubut</option>
                 <option value="Córdoba">Córdoba</option>
                 <option value="Corrientes">Corrientes</option>
                 <option value="Entre Ríos">Entre Ríos</option>
                 <option value="Formosa">Formosa</option>
                 <option value="Jujuy">Jujuy</option>
                 <option value="La Pampa">La Pampa</option>
                 <option value="La Rioja">La Rioja</option>
                 <option value="Mendoza">Mendoza</option>
                 <option value="Misiones">Misiones</option>
                 <option value="Neuquén">Neuquén</option>
                 <option value="Río Negro">Río Negro</option>
                 <option value="Salta">Salta</option>
                 <option value="San Juan">San Juan</option>
                 <option value="San Luis">San Luis</option>
                 <option value="Santa Cruz">Santa Cruz</option>
                 <option value="Santa Fe">Santa Fe</option>
                 <option value="Santiago del Estero">Santiago del Estero</option>
                 <option value="Tierra del Fuego">Tierra del Fuego</option>
                 <option value="Tucumán">Tucumán</option>
            </select><br>
            <label id="city_or_neighborhood_label">Ciudad:</label>
            <input type="text" name="city" id="city_input"><br>
            <select name="neighborhood" id="neighborhood_input" style="display: none;">
                <option value="" selected>Seleccionar Opción</option>
                  <option value="Agronomía">Agronomía</option>
                  <option value="Almagro">Almagro</option>
                  <option value="Balvanera">Balvanera</option>
                  <option value="Barracas">Barracas</option>
                  <option value="Belgrano">Belgrano</option>
                  <option value="Boedo">Boedo</option>
                  <option value="Caballito">Caballito</option>
                  <option value="Chacarita">Chacarita</option>
                  <option value="Coghlan">Coghlan</option>
                  <option value="Colegiales">Colegiales</option>
                  <option value="Constitución">Constitución</option>
                  <option value="Flores">Flores</option>
                  <option value="Floresta">Floresta</option>
                  <option value="La Boca">La Boca</option>
                  <option value="La Paternal">La Paternal</option>
                  <option value="Liniers">Liniers</option>
                  <option value="Mataderos">Mataderos</option>
                  <option value="Monserrat">Monserrat</option>
                  <option value="Monte Castro">Monte Castro</option>
                  <option value="Nueva Pompeya">Nueva Pompeya</option>
                  <option value="Núñez">Núñez</option>
                  <option value="Palermo">Palermo</option>
                  <option value="Parque Avellaneda">Parque Avellaneda</option>
                  <option value="Parque Chacabuco">Parque Chacabuco</option>
                  <option value="Parque Chas">Parque Chas</option>
                  <option value="Parque Patricios">Parque Patricios</option>
                  <option value="Puerto Madero">Puerto Madero</option>
                  <option value="Recoleta">Recoleta</option>
                  <option value="Retiro">Retiro</option>
                  <option value="Saavedra">Saavedra</option>
                  <option value="San Cristóbal">San Cristóbal</option>
                  <option value="San Nicolás">San Nicolás</option>
                  <option value="San Telmo">San Telmo</option>
                  <option value="Vélez Sársfield">Vélez Sársfield</option>
                  <option value="Versalles">Versalles</option>
                  <option value="Villa Crespo">Villa Crespo</option>
                  <option value="Villa del Parque">Villa del Parque</option>
                  <option value="Villa Devoto">Villa Devoto</option>
                  <option value="Villa General Mitre">Villa General Mitre</option>
                  <option value="Villa Lugano">Villa Lugano</option>
                  <option value="Villa Luro">Villa Luro</option>
                  <option value="Villa Ortúzar">Villa Ortúzar</option>
                  <option value="Villa Pueyrredón">Villa Pueyrredón</option>
                  <option value="Villa Real">Villa Real</option>
                  <option value="Villa Riachuelo">Villa Riachuelo</option>
                  <option value="Villa Santa Rita">Villa Santa Rita</option>
                  <option value="Villa Soldati">Villa Soldati</option>
                  <option value="Villa Urquiza">Villa Urquiza</option>
            </select><br>
        </div>
        <label>Subir DNI (Frente y Dorso):</label>
        <input type="file" name="dni[]" multiple required><br>
        <label>Subir Matrícula:</label>
        <input type="file" name="matricula[]" multiple required><br>
        <label>Subir Título:</label>
        <input type="file" name="titulo[]" multiple required><br>
        <button type="submit">Registrar</button>
    </form>
    <p id="pd-form-message" style="display:none;"></p>
    <script>
        document.getElementById('service_mode').addEventListener('change', function() {
            var locationFields = document.getElementById('location_fields');
            locationFields.style.display = this.value === 'Presencial' ? 'block' : 'none';
        });

        document.getElementById('province').addEventListener('change', function() {
            var cityLabel = document.getElementById('city_or_neighborhood_label');
            var cityInput = document.getElementById('city_input');
            var neighborhoodInput = document.getElementById('neighborhood_input');

            if (this.value === 'CABA') {
                cityLabel.textContent = 'Barrio:';
                cityInput.style.display = 'none';
                neighborhoodInput.style.display = 'block';
            } else {
                cityLabel.textContent = 'Ciudad:';
                cityInput.style.display = 'block';
                neighborhoodInput.style.display = 'none';
            }
        });

        document.getElementById('pd-registration-form').addEventListener('submit', function(event) {
    event.preventDefault();
    let formData = new FormData(this);
    fetch('<?php echo admin_url('admin-ajax.php?action=pd_handle_form_submission'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('pd-form-message').textContent = data.data.message;
            document.getElementById('pd-form-message').style.display = 'block';
            document.getElementById('pd-registration-form').style.display = 'none';
        } else {
            console.error("Error en la respuesta AJAX: ", data);
            alert(data.data.message + (data.data.db_error ? '\\nDB Error: ' + data.data.db_error : ''));
        }
    })
    .catch(error => {
        console.error("Error en la solicitud AJAX: ", error);
        alert("Error al conectar con el servidor.");
    });
});
            </script>
            <?php
            return ob_get_clean();
}
add_shortcode('pd_registration_form', 'pd_registration_form_shortcode');

// Shortcode para la lista de profesionales con opción de ver perfil detallado
function pd_professionals_list_shortcode() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'professionals';

    // Obtener parámetros del filtro y búsqueda
    $search_query = isset($_GET['search_query']) ? sanitize_text_field($_GET['search_query']) : '';
    $sort_order = isset($_GET['sort_order']) ? sanitize_text_field($_GET['sort_order']) : 'recent';
    $view_id = isset($_GET['professional_id']) ? intval($_GET['professional_id']) : 0;

    // Mostrar perfil individual si se selecciona un profesional
    function pd_display_professional_profile($view_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'professionals';

        if ($view_id) {
            $professional = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $view_id));
            if ($professional) {
                ob_start();
                ?>
                <div class="pd-professional-profile">
                    <h2>Perfil del profesional</h2>
                    <img class="pd-profile-image" src="<?php echo esc_url($professional->profile_image); ?>" alt="<?php echo esc_attr($professional->first_name); ?>" style="max-width: 150px; border-radius: 8px;">
                    <p><strong>Nombre:</strong> <?php echo esc_html($professional->first_name . ' ' . $professional->last_name); ?></p>
                    <p><strong>Presentación:</strong> <?php echo esc_html($professional->biography); ?></p>
                    <p><strong>Modo de servicio:</strong> <?php echo esc_html($professional->service_mode); ?></p>
                    <p><strong>Provincia:</strong> <?php echo esc_html($professional->province ? $professional->province : 'No especificado'); ?></p>
                    <p><strong>Ciudad:</strong> <?php echo esc_html($professional->city ? $professional->city : 'No especificado'); ?></p>
                    <p><strong>Área de psicología:</strong> <?php echo esc_html($professional->psychology_area); ?></p>

<!-- Nuevo Formulario de Contacto -->
<form id="pd-contact-form">
    <label>Nombre Completo:</label>
    <input type="text" name="full_name" required><br>

    <label>Correo Electrónico:</label>
    <input type="email" name="email" required><br>

    <label>Teléfono:</label>
    <input type="text" name="phone" required><br>

    <input type="hidden" name="professional_id" value="<?php echo esc_attr($professional->id); ?>">

    <button type="submit">Contactar</button>
</form>

<script>
    document.getElementById('pd-contact-form').addEventListener('submit', function(event) {
        event.preventDefault();

        let formData = new FormData(this);
        formData.append('action', 'pd_send_contact_email'); // Asegura que se envía la acción correcta

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("El correo ha sido enviado correctamente.");
            } else {
                alert("Error al enviar el correo: " + data.message + (data.error_detail ? " (" + data.error_detail + ")" : ""));
            }
        })
        .catch(error => console.error("Error en la solicitud AJAX: ", error));
    });
</script>


<!-- Enlace con imagen de WhatsApp -->
<div style="text-align: center; margin-bottom: 10px;">
    <a href="https://wa.me/5491140698762" target="_blank">
        <img src="https://decires-psicologia.com.ar/wp-content/uploads/2025/03/WhatsApp.svg_.png" alt="WhatsApp" style="width: 60px; height: 60px;">
    </a>
</div>

<!-- Botón Volver -->
<a href="/directorio-de-profesionales/" class="button" id="back-button">Volver</a>

                </div>
                <?php
                return ob_get_clean();
            }
        }
        return '<p>Profesional no encontrado.</p>';
    }

    ob_start();

    // Si se seleccionó un profesional, mostrar su perfil y ocultar la lista
    if ($view_id) {
        echo pd_display_professional_profile($view_id);
    } else {
        // Construir consulta con filtros dinámicos
        $where_clause = 'approved = 1'; // Filtrar solo profesionales aprobados
        if (!empty($search_query)) {
            $where_clause .= $wpdb->prepare(
                " AND (first_name LIKE %s OR last_name LIKE %s OR biography LIKE %s)",
                "%{$search_query}%", "%{$search_query}%", "%{$search_query}%"
            );
        }

        // Ordenar resultados según la opción seleccionada
        $order_clause = "ORDER BY position ASC"; // Ordenar por la posición asignada
        if ($sort_order === 'alphabetical_asc') {
            $order_clause = "ORDER BY first_name ASC";
        } elseif ($sort_order === 'alphabetical_desc') {
            $order_clause = "ORDER BY first_name DESC";
        }

        // Obtener profesionales aprobados
        $professionals = $wpdb->get_results("SELECT * FROM $table_name WHERE $where_clause $order_clause");

        ?>
        <div id="pd-professionals-container">
            <!-- Formulario de búsqueda y filtros -->
            <form id="pd-filters-form" method="GET" action="">
                <input type="hidden" name="page_id" value="<?php echo esc_attr(get_the_ID()); ?>">
                <input type="text" name="search_query" placeholder="Buscar por nombre, apellido o biografía"
                    value="<?php echo esc_attr($search_query); ?>">
                <select name="sort_order">
                    <option value="recent" <?php selected($sort_order, 'recent'); ?>>Más Recientes</option>
                    <option value="alphabetical_asc" <?php selected($sort_order, 'alphabetical_asc'); ?>>A-Z</option>
                    <option value="alphabetical_desc" <?php selected($sort_order, 'alphabetical_desc'); ?>>Z-A</option>
                </select>
                <button type="submit">Filtrar</button>
            </form>

            <!-- Lista de profesionales -->
            <div id="pd-professionals-list">
                <?php if (!empty($professionals)): ?>
                    <?php foreach ($professionals as $pro): ?>
                        <div class="pd-professional-card">
                            <img class="pd-profile-image" src="<?php echo esc_url($pro->profile_image); ?>" alt="Imagen de <?php echo esc_attr($pro->first_name); ?>">
                            <div class="pd-professional-info">
                                <h3><?php echo esc_html($pro->first_name . ' ' . $pro->last_name); ?></h3>
                                <p><?php echo wp_trim_words(esc_html($pro->biography), 30, '...'); ?></p>

<!-- Formulario de Contacto Directo -->
<a href="?page_id=<?php echo get_the_ID(); ?>&professional_id=<?php echo $pro->id; ?>" class="button">Ver Perfil</a>

<!-- Formulario de Contacto Directo -->
<form id="pd-contact-form" class="pd-contact-form pd-contact-form-<?php echo $pro->id; ?>">
    <label>Nombre Completo:</label>
    <input type="text" name="full_name" required><br>

    <label>Correo Electrónico:</label>
    <input type="email" name="email" required><br>

    <label>Teléfono:</label>
    <input type="text" name="phone" required><br>

    <input type="hidden" name="professional_id" value="<?php echo esc_attr($pro->id); ?>">
    <button type="submit">Contactar</button>
</form>

<!-- Enlace con imagen de WhatsApp -->
<div style="text-align: center; margin-bottom: 10px;">
    <a href="https://wa.me/5491140698762" target="_blank">
        <img src="https://decires-psicologia.com.ar/wp-content/uploads/2025/03/WhatsApp.svg_.png" alt="WhatsApp" style="width: 60px; height: 60px;">
    </a>
</div>

<script>
    document.querySelector('.pd-contact-form.pd-contact-form-<?php echo $pro->id; ?>').addEventListener('submit', function(event) {
        event.preventDefault();

        let formData = new FormData(this);
        formData.append('action', 'pd_send_contact_email');

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirigir a la página de éxito
                window.location.href = 'https://decires-psicologia.com.ar/pagina-de-contacto-realizado/';
            } else {
                // Redirigir a la misma página de éxito incluso si hay un error
                window.location.href = 'https://decires-psicologia.com.ar/pagina-de-contacto-realizado/';
            }
        })
        .catch(error => {
            console.error("Error en la solicitud AJAX: ", error);
            // Redirigir a la página de éxito en caso de error en el fetch
            window.location.href = 'https://decires-psicologia.com.ar/pagina-de-contacto-realizado/';
        });
    });
</script>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No se encontraron profesionales.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    return ob_get_clean();
}
add_shortcode('pd_professionals_list', 'pd_professionals_list_shortcode');
