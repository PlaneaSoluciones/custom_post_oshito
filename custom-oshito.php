<?php
/**
 * CUSTOM POST BY OSHITO
 * 
 * Archivo principal para la gestión de Custom Post Types, metaboxes y shortcodes personalizados.
 * Adaptada a DIVI y PHP 8.3+
 * 
 * @package Custom Post Oshito
 * @version 2.0
 * @author  Oshito
 */

/* =========================
   LISTADOS Y SHORTCODES
   ========================= */

/**
 * Shortcode para listar custom posts.
 *
 * @param array $atts Atributos del shortcode.
 * @return string HTML generado con el listado.
 */
function listar_custom_funcion($atts) { //adaptada a DIVI y PHP 8.3

    $atts = shortcode_atts([
        'nombre'          => '',
        'cantidad'        => 10,
        'columnas'        => 4,
        'orderby'         => 'date',
        'order'           => 'ASC',
        'enlace'          => true,
        'enlace_externo'  => '',
        'post_status'     => 'publish',
        'year'            => '',
        'agrupado'        => false,
    ], $atts);

    $estados_listados = explode(",", $atts['post_status']);

    ob_start();

    $control_temporal = [
        'ciclo' => 0,
        'fin'   => 0,
    ];

    if ($atts['agrupado']) {
        $control_temporal = intervalo_tiempo($atts['nombre']);
    }

    while ($control_temporal['ciclo'] >= $control_temporal['fin']) {

        $args = [
            'post_type'      => $atts['nombre'],
            'posts_per_page' => $atts['cantidad'],
            'orderby'        => $atts['orderby'],
            'order'          => $atts['order'],
            'post_status'    => $estados_listados,
            'year'           => $atts['year'],
        ];

        if ($atts['agrupado']) {
            $args['year'] = $control_temporal['ciclo'];
        }

        $the_query = new WP_Query($args);

        if ($the_query->have_posts()) {
            echo "<div class='" . esc_attr($atts['nombre']) . " marco_custom'>";
            if ($atts['agrupado']) echo "<div class='agrupado'><h2>" . esc_html($control_temporal['ciclo']) . "</h2>";

            while ($the_query->have_posts()) {
                $the_query->the_post();

                if ($atts['enlace'] !== true) echo "<a href='" . esc_url(get_the_permalink()) . "'>";
                if ($atts['enlace_externo'] != "") echo "<a href='" . esc_url(extraer_custom($atts['enlace_externo'])) . "' target='_blank'>";
                echo "<div class='contenedor'>";
                elemento_listado_custom($atts['nombre']);
                echo "</div>";
                if ($atts['enlace'] !== true || $atts['enlace_externo'] != "") echo "</a>";
            }

            echo '</div>';
            if ($atts['agrupado']) echo "</div>";

            wp_reset_postdata();
        }

        $control_temporal['ciclo'] -= 1;
    }

    $posts = ob_get_clean();

    return $posts;
}

add_shortcode('listar_custom', 'listar_custom_funcion');

/**
 * Calcula el intervalo de años de los posts de un custom post type.
 *
 * @param string $nombre_custom Nombre del custom post type.
 * @return array ['fin' => int, 'ciclo' => int]
 */
function intervalo_tiempo($nombre_custom) {
    $fecha_mayor = 0;
    $fecha_menor = 0;

    $args = [
        'post_type'      => $nombre_custom,
        'posts_per_page' => 1,
        'orderby'        => "date",
        'order'          => "desc",
    ];
    $the_query = new WP_Query($args);

    if ($the_query->have_posts()) {
        while ($the_query->have_posts()) {
            $the_query->the_post();
            $fecha_mayor = get_the_date("Y");
        }
        wp_reset_postdata();
    }

    $args['order'] = "asc";
    $the_query = new WP_Query($args);

    if ($the_query->have_posts()) {
        while ($the_query->have_posts()) {
            $the_query->the_post();
            $fecha_menor = get_the_date("Y");
        }
        wp_reset_postdata();
    }

    return [
        'fin'   => $fecha_menor,
        'ciclo' => $fecha_mayor,
    ];
}

/**
 * Shortcode para listar elementos relacionados de un custom post type.
 *
 * @param array $atts Atributos del shortcode.
 * @return void
 */
function listar_custom_relacionado_funcion($atts) { //adaptada a PHP 8.3

    $atts = shortcode_atts([
        'relacionado'    => 'autor',
        'cantidad'       => -1,
        'orderby'        => 'date',
        'order'          => 'ASC',
        'relacion'       => 'autores_publicacion',
        'id_original'    => '-1',
        'datos_extra'    => '-1',
        'titulo'         => 'este es el título',
        'post_status'    => 'publish',
    ], $atts);

    $estados_listados = explode(",", $atts['post_status']);

    if ($atts['id_original'] == "-1") $atts['id_original'] = get_the_ID();

    if ($atts['orderby'] == 'title') $atts['order'] = 'DESC';

    $args = [
        'post_type'      => $atts['relacionado'],
        'posts_per_page' => $atts['cantidad'],
        'orderby'        => $atts['orderby'],
        'order'          => $atts['order'],
        'post_status'    => $estados_listados,
    ];

    $listado = extraer_custom_ID($atts['id_original'], $atts['relacion']);

    $the_query = new WP_Query($args);
    if ($the_query->have_posts()) {
        $he_entrado = false;
        while ($the_query->have_posts()) {
            $the_query->the_post();

            if (comprobar_marcado(get_the_ID(), $listado)) {
                if (!$he_entrado) {
                    $he_entrado = true;
                    echo "<h2>" . esc_html($atts['titulo']) . "</h2>";
                    echo "<ul class='" . esc_attr($atts['relacionado']) . "'>";
                }
                echo "<li><a href='" . esc_url(get_permalink()) . "'>" . esc_html(get_the_title()) . "</a></li>";
            }
        }

        if ($atts['datos_extra'] != '-1') {
            foreach (explode(",", extraer_custom_ID($atts['id_original'], $atts['datos_extra'])) as $dato) {
                if ($dato != "") echo "<li>" . esc_html($dato) . "</li>";
            }
        }
        if ($atts['datos_extra'] != "-1" && $he_entrado) {
            echo "</ul>";
        }

        wp_reset_postdata();

    } else {
        echo "<p>" . esc_html__('Ups, no hay contenido aún...') . "</p>";
    }
}

add_shortcode('listar_custom_relacionado', 'listar_custom_relacionado_funcion');

/**
 * Shortcode para listar elementos relacionados por ID.
 *
 * @param array $atts Atributos del shortcode.
 * @return void
 */
function listar_custom_relacionado_funcion_id($atts) { //adaptada a PHP 8.3

    $atts = shortcode_atts([
        'relacionado'         => 'autor',
        'cantidad'            => -1,
        'relacion'            => 'autores_publicacion',
        'id_original'         => '-1',
        'datos_extra'         => '-1',
        'listado_relacionado' => -1,
        'titulo'              => 'este es el título',
        'post_status'         => 'publish',
    ], $atts);

    $estados_listados = explode(",", $atts['post_status']);

    if ($atts['id_original'] == "-1") $atts['id_original'] = get_the_ID();

    $args = [
        'post_type'      => $atts['relacionado'],
        'posts_per_page' => $atts['cantidad'],
        'post_status'    => $estados_listados,
    ];

    $the_query = new WP_Query($args);
    if ($the_query->have_posts()) {
        $he_entrado = false;
        while ($the_query->have_posts()) {
            $the_query->the_post();

            $listado = extraer_custom_ID(get_the_ID(), $atts['listado_relacionado']);

            if (comprobar_marcado($atts['id_original'], $listado)) {
                if (!$he_entrado) {
                    $he_entrado = true;
                    echo "<h2>" . esc_html($atts['titulo']) . "</h2>";
                    echo "<ul class='" . esc_attr($atts['relacionado']) . "'>";
                }
                echo "<li><a href='" . esc_url(get_permalink()) . "'>" . esc_html(get_the_title()) . "</a></li>";
            }
        }

        if ($atts['datos_extra'] != '-1') {
            foreach (explode(",", extraer_custom_ID($atts['id_original'], $atts['datos_extra'])) as $dato) {
                if ($dato != "") echo "<li>" . esc_html($dato) . "</li>";
            }
        }
        if ($atts['datos_extra'] != "-1" && $he_entrado) {
            echo "</ul>";
        }

        wp_reset_postdata();

    } else {
        echo "<p>" . esc_html__('Ups, no hay contenido aún...') . "</p>";
    }
}

add_shortcode('listar_custom_relacionado_id', 'listar_custom_relacionado_funcion_id');

/**
 * Shortcode para mostrar un campo custom de un post.
 *
 * @param array $atts Atributos del shortcode.
 * @return void
 */
function mostrar_custom_funcion($atts) {
    $atts = shortcode_atts([
        'nombre' => 'entradilla',
        'titulo' => '',
    ], $atts);
    $texto = extraer_custom($atts['nombre']);
    if ($texto != "") echo "<h2>" . esc_html($atts['titulo']) . "</h2>" . esc_html($texto);
}
add_shortcode('mostrar_custom', 'mostrar_custom_funcion');

/**
 * Extrae el valor de un campo custom del post actual.
 *
 * @param string $nombre Nombre del campo.
 * @return string Valor del campo.
 */
function extraer_custom($nombre) {
    $meta = get_post_meta(get_the_ID(), $nombre);
    if (isset($meta[0]) && $meta[0] != "") {
        return $meta[0];
    }
    return '';
}

/**
 * Extrae el valor de un campo custom de un post por ID.
 *
 * @param int $id_post ID del post.
 * @param string $nombre Nombre del campo.
 * @return string Valor del campo.
 */
function extraer_custom_ID($id_post, $nombre) {
    $meta = get_post_meta($id_post, $nombre);
    if (isset($meta[0]) && $meta[0] != "") {
        return $meta[0];
    }
    return '';
}

/* =========================
   REGISTRO DE CUSTOM POSTS
   ========================= */

if (!function_exists('iniciar_custom')):
/**
 * Registra los custom post types definidos en $argumentos.
 *
 * @return void
 */
function iniciar_custom() {
    global $argumentos;

    foreach ($argumentos as $argumento) {
        if ($argumento["nombre_custom"] != "page") {

            $labels = [
                'name' => _x($argumento["label"], 'post type general name')
            ];

            $args = [
                'labels'   => $labels,
                'public'   => true,
                'supports' => ['title', 'revisions', 'custom-fields'],
            ];

            if (!empty($argumento["editor"])) {
                $args['supports'][] = "editor";
            }

            if (!empty($argumento["imagen_destacada"])) {
                $args['supports'][] = "thumbnail";
            }

            if (!empty($argumento["resumen"])) {
                $args['supports'][] = "excerpt";
            }

            register_post_type($argumento["nombre_custom"], $args);
        }
    }
}
endif;

if (!function_exists('add_custom_metaboxes')):
/**
 * Añade metaboxes personalizados a los custom post types.
 *
 * @return void
 */
function add_custom_metaboxes() {
    global $argumentos;

    foreach ($argumentos as $argumento) {
        add_meta_box(
            'oshito_meta_' . $argumento["nombre_custom"],
            'Metabox por Oshito',
            'oshito_metabox',
            $argumento["nombre_custom"],
            'normal',
            'default',
            $argumento
        );
    }
}
endif;

if (!function_exists('oshito_metabox')):
/**
 * Callback para mostrar los campos de los metaboxes.
 *
 * @param WP_Post $post El objeto post.
 * @param array $argumento Argumentos del metabox.
 * @return void
 */
function oshito_metabox($post, $argumento) {

    $output = '';

    if (!empty($argumento['args']['metabox'])) {
        foreach ($argumento['args']['metabox'] as $meta) {

            $output .= "<div>";

            switch ($meta["tipo"]) {
                case "texto_simple":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    $output .= "<input name='" . esc_attr($meta["nombre"]) . "' type='text' id='" . esc_attr($meta["nombre"]) . "' size='80' value='";
                    $output .= esc_attr(get_post_meta($post->ID, $meta["nombre"], true));
                    $output .= "'>";
                    break;

                case "texto_lineas":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    $output .= "<textarea name='" . esc_attr($meta["nombre"]) . "' id='" . esc_attr($meta["nombre"]) . "' rows='5' cols='80'>";
                    $output .= esc_html(get_post_meta($post->ID, $meta["nombre"], true));
                    $output .= "</textarea>";
                    break;

                case "texto_complejo":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    campo_editor_wordpress($post, $meta["nombre"]);
                    break;

                case "imagen":
                    campo_imagen_wordpress($post, $meta["nombre"], $meta["descripcion"]);
                    break;

                case "seleccion":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    $seleccionada = get_post_meta($post->ID, $meta["nombre"], true);
                    $output .= "<select name='" . esc_attr($meta["nombre"]) . "' id='" . esc_attr($meta["nombre"]) . "'>";
                    foreach ($meta['opciones'] as $opcion) {
                        $output .= "<option value='" . esc_attr($opcion["valor"]) . "'";
                        if ($seleccionada == $opcion["valor"]) $output .= " selected='selected'";
                        $output .= ">" . esc_html($opcion["descripcion"]) . "</option>";
                    }
                    $output .= "</select>";
                    break;

                case "relacionados":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    $output .= mostrar_relacionados($meta["custom_relacionado"], $meta["nombre"], get_post_meta($post->ID, $meta["nombre"], true), $meta["unico"]);
                    break;

                case "categoria_relacionada":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    $output .= mostrar_categorias_custom($meta["custom"], $meta["unico"]);
                    break;

                case "direccion_maps":
                    $output .= "<h2>" . esc_html($meta["descripcion"]) . "</h2>";
                    $output .= "<p>Localidad: <input name='" . esc_attr($meta["nombre"] . "_localidad") . "' type='text' id='" . esc_attr($meta["nombre"] . "_localidad") . "' size='60' value='";
                    $output .= esc_attr(get_post_meta($post->ID, $meta["nombre"] . "_localidad", true));
                    $output .= "' onchange='mapa.getCoords()'></p>";

                    $output .= "<p>Dirección: <input name='" . esc_attr($meta["nombre"]) . "' type='text' id='" . esc_attr($meta["nombre"]) . "' size='60' value='";
                    $output .= esc_attr(get_post_meta($post->ID, $meta["nombre"], true));
                    $output .= "' onchange='mapa.getCoords()'></p>";

                    $output .= "<p>Información Burbuja: <input name='" . esc_attr($meta["nombre"] . "_info_burbuja") . "' type='text' id='" . esc_attr($meta["nombre"] . "_info_burbuja") . "' size='60' value='";
                    $output .= esc_attr(get_post_meta($post->ID, $meta["nombre"] . "_info_burbuja", true));
                    $output .= "'></p>";

                    $output .= "<p>Latitud: <input name='" . esc_attr($meta["nombre"] . "_latitud") . "' type='text' id='" . esc_attr($meta["nombre"] . "_latitud") . "' size='20' value='";
                    $output .= esc_attr(get_post_meta($post->ID, $meta["nombre"] . "_latitud", true));
                    $output .= "' readonly='readonly'> ";

                    $output .= "Longitud: <input name='" . esc_attr($meta["nombre"] . "_longitud") . "' type='text' id='" . esc_attr($meta["nombre"] . "_longitud") . "' size='20' value='";
                    $output .= esc_attr(get_post_meta($post->ID, $meta["nombre"] . "_longitud", true));
                    $output .= "' readonly='readonly'></p>";

                    $output .= campo_mapa($meta["nombre"]);

                    break;
            }

            $output .= '</div>';
        }
    }
    echo $output;
}
endif;

/**
 * Guarda los valores de los metaboxes personalizados.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function oshito_guardar_meta($post_id) {
    global $argumentos;
    foreach ($argumentos as $argumento) {
        if (!empty($argumento["metabox"])) {
            foreach ($argumento["metabox"] as $meta) {
                switch ($meta["tipo"]) {
                    case 'relacionados':
                        $relacionados = "";
                        if (isset($_POST[$meta["nombre"]]) && is_array($_POST[$meta["nombre"]])) {
                            foreach ($_POST[$meta["nombre"]] as $relacionado) $relacionados .= $relacionado . ',';
                        }
                        update_post_meta($post_id, $meta["nombre"], $relacionados);
                        break;

                    case 'direccion_maps':
                        update_post_meta($post_id, $meta["nombre"], $_POST[$meta["nombre"]] ?? '');
                        update_post_meta($post_id, $meta["nombre"] . "_localidad", $_POST[$meta["nombre"] . "_localidad"] ?? '');
                        update_post_meta($post_id, $meta["nombre"] . "_latitud", $_POST[$meta["nombre"] . "_latitud"] ?? '');
                        update_post_meta($post_id, $meta["nombre"] . "_longitud", $_POST[$meta["nombre"] . "_longitud"] ?? '');
                        update_post_meta($post_id, $meta["nombre"] . "_info_burbuja", $_POST[$meta["nombre"] . "_info_burbuja"] ?? '');
                        break;

                    default:
                        update_post_meta($post_id, $meta["nombre"], $_POST[$meta["nombre"]] ?? '');
                        break;
                }
            }
        }
    }
}

/* =========================
   UTILIDADES Y CAMPOS
   ========================= */

/**
 * Muestra un campo de mapa de Google Maps.
 *
 * @param string $campo_direccion Nombre del campo.
 * @return string HTML del campo mapa.
 */
function campo_mapa($campo_direccion) {
    ob_start();
    ?>
    <script type="text/javascript" src="https://maps.google.com/maps/api/js?key=AIzaSyCEthvnbnRYYcoMN3KlFpNfbwKaIjLJsug&callback=initMap"></script>
    <script>
    mapa = {
        map : false,
        initMap : function() {
            mapa.map = new google.maps.Map(document.getElementById('mapa'), {
                center: {lat: 43.2686751, lng: -2.9340005},
                scrollwheel: false,
                zoom: 14,
                zoomControl: true,
                rotateControl : false,
                mapTypeControl: true,
                streetViewControl: false,
            });
        },
        getCoords : function() {
            mapa.marker = new google.maps.Marker({
                position: {lat: 43.2686751, lng: -2.9340005},
                draggable: false
            });
            mapa.marker.setMap(mapa.map);
            var geocoder = new google.maps.Geocoder();
            var address = document.getElementById('<?php echo $campo_direccion."_localidad" ?>').value + ", " + document.getElementById('<?php echo $campo_direccion ?>').value;
            if(address!='') {
                geocoder.geocode({ 'address': address}, function(results, status) {
                    if (status == 'OK') {
                        document.getElementById("<?php echo $campo_direccion."_latitud" ?>").value=results[0].geometry.location.lat();
                        document.getElementById("<?php echo $campo_direccion."_longitud" ?>").value=results[0].geometry.location.lng();
                        mapa.marker.setPosition(results[0].geometry.location);
                        mapa.map.setCenter(mapa.marker.getPosition());
                    }
                });
            }
        }
    }
    function iniciar(){
        mapa.initMap();
        mapa.getCoords();
    }
    window.onload = iniciar;
    </script>
    <div id="mapa" style="width: 450px; height: 350px;"> </div>
    <?php
    $output = ob_get_clean();
    return $output;
}

/**
 * Shortcode para mostrar un mapa con marcadores.
 *
 * @param array $atts Atributos del shortcode.
 * @return string HTML del mapa.
 */
function mostrar_mapa_funcion($atts) {
    $atts = shortcode_atts([
        'campo_direccion' => 'direccion',
        'listar'          => '',
    ], $atts);

    ob_start();
    ?>
    <script type="text/javascript" src="https://maps.google.com/maps/api/js?key=AIzaSyCEthvnbnRYYcoMN3KlFpNfbwKaIjLJsug&callback=initMap"></script>
    <script>
    function initMap() {
        var map;
        var bounds = new google.maps.LatLngBounds();
        var mapOptions = {
            mapTypeId: 'roadmap'
        };
        map = new google.maps.Map(document.getElementById("mapCanvas"), mapOptions);
        map.setTilt(50);
        var markers = [
            <?php
            if ($atts['listar'] == '') {
                echo "['" . esc_js(get_the_title()) . "', " . floatval(extraer_custom($atts['campo_direccion'] . "_latitud")) . ", " . floatval(extraer_custom($atts['campo_direccion'] . "_longitud")) . ", '" . esc_js(extraer_custom($atts['campo_direccion'] . "_info_burbuja")) . "', '" . esc_url(get_the_permalink()) . "'],";
            } else {
                $args = [
                    'post_type' => $atts['listar'],
                ];
                $puntos_mapa = new WP_Query($args);
                if ($puntos_mapa->have_posts()) {
                    while ($puntos_mapa->have_posts()) {
                        $puntos_mapa->the_post();
                        echo "['" . esc_js(get_the_title()) . "', " . floatval(extraer_custom($atts['campo_direccion'] . "_latitud")) . ", " . floatval(extraer_custom($atts['campo_direccion'] . "_longitud")) . ", '" . esc_js(extraer_custom($atts['campo_direccion'] . "_info_burbuja")) . "', '" . esc_url(get_the_permalink()) . "'],";
                    }
                    wp_reset_postdata();
                }
            }
            ?>
        ];
        var infoWindow = new google.maps.InfoWindow(), marker, i;
        for (i = 0; i < markers.length; i++) {
            var position = new google.maps.LatLng(markers[i][1], markers[i][2]);
            bounds.extend(position);
            marker = new google.maps.Marker({
                position: position,
                map: map,
                title: markers[i][0]
            });
            google.maps.event.addListener(marker, 'click', (function(marker, i) {
                return function() {
                    infoWindow.setContent('<div class="burbuja"><h4>' + markers[i][0] + '</h4>' + markers[i][3] + '<br/><a href="' + markers[i][4] + '">más información</a>' + '</div>');
                    infoWindow.open(map, marker);
                }
            })(marker, i));
            map.fitBounds(bounds);
        }
        var boundsListener = google.maps.event.addListener((map), 'bounds_changed', function(event) {
            this.setZoom(14);
            google.maps.event.removeListener(boundsListener);
        });
    }
    google.maps.event.addDomListener(window, 'load', initMap);
    </script>
    <div id="mapCanvas" style="height:300px;width:500px;"></div>
    <?php
    $output = ob_get_clean();
    return $output;
}

add_shortcode('mostrar_mapa', 'mostrar_mapa_funcion');

if (!function_exists('mostrar_relacionados')):
/**
 * Muestra una select con otro custom post type que queremos relacionar.
 *
 * @param string $custom_relacionado Nombre del custom post relacionado.
 * @param string $meta_nombre Nombre del campo meta.
 * @param string $lista Lista de IDs relacionados.
 * @param bool $unico Si solo permite uno.
 * @return string HTML del selector.
 */
function mostrar_relacionados($custom_relacionado, $meta_nombre, $lista, $unico) {
    $args = [
        'post_type'      => $custom_relacionado,
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ];
    $consulta = new WP_Query($args);
    $output = '';
    $multiple = !$unico ? "multiple='yes'" : "";
    $output .= "<p><select $multiple name='" . esc_attr($meta_nombre) . "[]' id='" . esc_attr($meta_nombre) . "'>";
    while ($consulta->have_posts()) {
        $consulta->the_post();
        $output .= "<option value='" . esc_attr(get_the_ID()) . "' ";
        if (comprobar_marcado(get_the_ID(), $lista)) $output .= "selected='selected'";
        $output .= ">" . esc_html(get_the_title()) . "</option>";
    }
    $output .= "</select></p>";
    wp_reset_postdata();
    return $output;
}
endif;

if (!function_exists('mostrar_categorias_custom')):
/**
 * Muestra una select con las categorias de un tipo de post.
 *
 * @param string $custom Nombre del custom post.
 * @param bool $unico Si solo permite una.
 * @return string HTML de las categorías.
 */
function mostrar_categorias_custom($custom, $unico) {
    $args = [
        'public'   => true,
        '_builtin' => false
    ];
    $salida = 'names';
    $operator = 'and';
    $taxonomies = get_taxonomies($args, $salida, $operator);
    $output = '';
    if ($taxonomies) {
        foreach ($taxonomies as $taxonomy) {
            $terms = get_terms([
                'taxonomy'   => $taxonomy,
                'hide_empty' => false,
            ]);
            foreach ($terms as $term) {
                $output .= esc_html($term->name) . ", ";
            }
        }
    }
    return $output;
}
endif;

if (!function_exists('comprobar_marcado')):
/**
 * Comprueba si un ID está marcado en una lista.
 *
 * @param int $id ID a comprobar.
 * @param string $lista Lista separada por comas.
 * @return bool
 */
function comprobar_marcado($id, $lista) {
    foreach (explode(",", $lista) as $elemento) {
        if ($elemento == $id) return true;
    }
    return false;
}
endif;

/**
 * Registra taxonomías propias y etiquetas para los custom post types.
 *
 * @return void
 */
function crear_taxonomias_propias() {
    global $argumentos;

    foreach ($argumentos as $argumento) {
        if (!empty($argumento["taxonomia_propia"])) {
            register_taxonomy(
                $argumento["taxonomia_propia"]["nombre"],
                $argumento["nombre_custom"],
                [
                    'label'        => $argumento["taxonomia_propia"]["descripcion"],
                    'hierarchical' => true,
                ]
            );
        }
        if (!empty($argumento["tag_propio"])) {
            register_taxonomy(
                $argumento["tag_propio"]["nombre"],
                $argumento["nombre_custom"],
                [
                    'label'        => $argumento["tag_propio"]["descripcion"],
                    'hierarchical' => true,
                ]
            );
        }
    }
}

/**
 * Crea un textarea WYSIWYG para el editor de WordPress.
 *
 * @param WP_Post $post El objeto post.
 * @param string $variable Nombre del campo.
 * @return void
 */
function campo_editor_wordpress($post, $variable) {
    $contenido = get_post_meta($post->ID, $variable, true);
    if (!$contenido) $contenido = '';
    wp_editor($contenido, $variable, ['textarea_rows' => '10', 'media_buttons' => true]);
}

/**
 * Crea un campo de imagen para el metabox.
 *
 * @param WP_Post $post El objeto post.
 * @param string $variable Nombre del campo.
 * @param string $texto_boton Texto del botón.
 * @return void
 */
function campo_imagen_wordpress($post, $variable, $texto_boton) {
    $stored_meta = get_post_meta($post->ID); ?>
    <p>
    <img style="max-width:200px;height:auto;" id="<?php echo esc_attr($variable); ?>-preview" src="<?php if (isset($stored_meta[$variable])) { echo esc_url($stored_meta[$variable][0]); } ?>" />
    <input type="button" id="<?php echo esc_attr($variable); ?>-button" class="button" value="<?php echo esc_attr($texto_boton); ?>" />
    <input type="text" name="<?php echo esc_attr($variable); ?>" id="<?php echo esc_attr($variable); ?>" class="<?php echo esc_attr($variable); ?>" value="<?php if (isset($stored_meta[$variable])) { echo esc_attr($stored_meta[$variable][0]); } ?>" style="visibility:hidden"/>
    </p>
    <script>
    jQuery('#<?php echo esc_js($variable); ?>-button').click(function() {
        var send_attachment_bkp = wp.media.editor.send.attachment;
        wp.media.editor.send.attachment = function(props, attachment) {
            jQuery('#<?php echo esc_js($variable); ?>').val(attachment.url);
            jQuery('#<?php echo esc_js($variable); ?>-preview').attr('src',attachment.url);
            wp.media.editor.send.attachment = send_attachment_bkp;
        }
        wp.media.editor.open();
        return false;
    });
    </script>
<?php
}

if (!function_exists('crear_custom')):
/**
 * Inicializa todos los hooks y acciones para los custom post types.
 *
 * @param array $argumentos Argumentos de configuración.
 * @return void
 */
function crear_custom($argumentos) {
    add_action('init', 'iniciar_custom', 10, 99);
    add_action('add_meta_boxes', 'add_custom_metaboxes');
    add_action('new_to_publish', 'oshito_guardar_meta', 10, 2);
    add_action('save_post', 'oshito_guardar_meta', 10, 2);
    add_action('init', 'crear_taxonomias_propias', 10, 99);
}
endif;

/**
 * Elimina los proyectos de Divi del backend.
 *
 * @return void
 */
function eliminar_proyectos_divi() {
    add_filter('et_project_posttype_args', 'mytheme_et_project_posttype_args', 10, 1);
    function mytheme_et_project_posttype_args($args) {
        return array_merge($args, [
            'public'              => false,
            'exclude_from_search' => false,
            'publicly_queryable'  => false,
            'show_in_nav_menus'   => false,
            'show_ui'             => false
        ]);
    }
}


/* =========================
   EJEMPLO DE USO
   ========================= */

/*
$argumentos[0] = array(
    'nombre_custom'		=>	'documentacion_femp',
    'label'				=>	'Documentación FEMP',
    'editor'			=>	false,
    'imagen_destacada'	=>	false,
    'taxonomia_propia'	=>	array('nombre'=>"tipo_documento", "descripcion"=>"Tipo de documento"),
    'metabox'			=>	array(
                                array('nombre'=>"archivos", "tipo"=>"texto_complejo", "descripcion"=>"Archivos para descarga (formato lista)"),
                            )
);

$argumentos[1] = array(
        'nombre_custom'		=>	'leg_municipal',
        'label'				=>	'Legislación Municipal',
        'editor'			=>	false,
        'imagen_destacada'	=>	false,
        'taxonomia_propia'	=>	array('nombre'=>"tipo_datos", "descripcion"=>"Tipo de datos"),
        'metabox'			=>	array(
                                    array('nombre'=>"archivos", "tipo"=>"texto_complejo", "descripcion"=>"Archivos para descarga (formato lista)"),
                                )
    );


$argumentos[2] = array(
        'nombre_custom'		=>	'experiencias',
        'label'				=>	'Experiencias Transformadoras',
        'editor'			=>	false,
        'imagen_destacada'	=>	true,
        'metabox'			=>	array(
                                    array('nombre'=>"entidad_local", "tipo"=>"texto_simple", "descripcion"=>"Entidad local"),
                                    array('nombre'=>"datos", "tipo"=>"texto_lineas", "descripcion"=>"Datos"),
                                    array('nombre'=>"descripcion", "tipo"=>"texto_lineas", "descripcion"=>"Descripción"),
                                    array('nombre'=>"objetivos", "tipo"=>"texto_lineas", "descripcion"=>"Objetivos"),
                                    array('nombre'=>"resultados", "tipo"=>"texto_lineas", "descripcion"=>"Resultados"),
                                    array('nombre'=>"archivos", "tipo"=>"texto_complejo", "descripcion"=>"Documentos Adjuntos (formato lista)"),
                                )
	);



crear_custom($argumentos);


*/
?>
