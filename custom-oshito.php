<?php
// 		CUSTOM POST BY OSHITO	//
// 		versión 1.5				//

/* LISTADOS */

/* definir esta funcion para listado custom elemento_listado_custom() */
function listar_custom_funcion($atts){ //adaptada a DIVI

	extract(shortcode_atts(array(
		'nombre'		=>	'',
		'cantidad'		=>	10,
		'columnas'		=>	4,
		'orderby'		=>	'date',
		'order'			=>	'ASC',
		'enlace'		=>	true,
		'enlace_externo'	=>	'',
		'post_status'		=>	'publish,',
		'year'					=>	'',
		'agrupado'			=>	false,

	), $atts));

	$estados_listados = explode(",", $post_status."," );

	ob_start();

	$control_temporal = array(
		'ciclo'			=>	0, //este será el fin, se inicializa en 1 para que el listado se haga sólo una vez
		'fin'			=>	0, //el ciclo será el año, se pone en 0 mientras no haya control temporal para que el listado se haga una vez
	);

	if($agrupado){
		$control_temporal = intervalo_tiempo($nombre);
	}

	while($control_temporal['ciclo'] >= $control_temporal['fin']):

	$args = array(
		'post_type'			=>	$nombre,
		'posts_per_page'	=>	$cantidad,
		'orderby'			=>	$orderby,
		'order'				=>	$order,
		'post_status' 		=> $estados_listados,
		'year'					=>	$year,
	);

	if($agrupado){
		$args['year']=$control_temporal['ciclo'];
	}

	$the_query = new WP_Query( $args );

	if ( $the_query->have_posts() ) :


		echo "<div class='". $nombre . " marco_custom'>";
		if($agrupado)echo "<div class='agrupado'><h2>".$control_temporal['ciclo']."</h2>";

		while ($the_query->have_posts()) : $the_query->the_post();

			if($enlace!=true)echo "<a href='".get_the_permalink()."'>";
			if($enlace_externo!="")echo "<a href='".extraer_custom($enlace_externo)."' target='_blank'>";
			echo "<div class='contenedor'>";
			elemento_listado_custom($nombre);
			echo "</div>";
			if($enlace!=true or $enlace_externo!="")echo "</a>";

		endwhile;

		echo '</div>';
		if($agrupado)echo "</div>";

		wp_reset_postdata();

	endif;

	$control_temporal['ciclo']-=1;

	endwhile;

	$posts = ob_get_contents();

	ob_end_clean();

	return $posts;
}

add_shortcode('listar_custom', 'listar_custom_funcion');

function intervalo_tiempo($nombre_custom){

	$args = array(
		'post_type'			=>	$nombre_custom,
		'posts_per_page'	=>	1,
		'orderby'			=>	"date",
		'order'				=>	"desc",
	);
	$the_query = new WP_Query( $args );

	if ( $the_query->have_posts() ) :
		while ($the_query->have_posts()) : $the_query->the_post();
			$fecha_mayor = get_the_date("Y");
		endwhile;
		wp_reset_postdata();
	endif;

	$args['order']=	"asc";

	$the_query = new WP_Query( $args );

	if ( $the_query->have_posts() ) :
		while ($the_query->have_posts()) : $the_query->the_post();
			$fecha_menor = get_the_date("Y");
		endwhile;
		wp_reset_postdata();
	endif;

	$control_temporal = array(
		'fin'			=>	$fecha_menor,
		'ciclo'			=>	$fecha_mayor,
	);

	return $control_temporal;
}

/* definir esta funcion para listado custom elemento_listado_relacionado_custom() */

function listar_custom_relacionado_funcion($atts){ //NO ESTA adaptada a DIVI

	extract(shortcode_atts(array(
		'relacionado'	=>	'autor',
		'cantidad'		=>	-1,
		'orderby'		=>	'date',
		'order'			=>	'ASC',
		'relacion'		=>	'autores_publicacion',
		'id_original'	=>	'-1',
		'datos_extra'	=>	'-1',
		'titulo'		=>	'este es el título',
		'post_status'		=>	'publish,',
	), $atts));

	$estados_listados = explode(",", $post_status."," );

	if($id_original=="-1")$id_original=get_the_ID();



	if($orderby == 'title') $order = 'DESC';

	$args = array(
		'post_type'	=>	$relacionado,
		'posts_per_page'	=>	$cantidad,
		'orderby'	=>	$orderby,
		'order'	=>	$order,
		'post_status'	=>	$post_status,
	);

	$listado = extraer_custom_ID($id_original, $relacion);

	$the_query = new WP_Query( $args );
	if ( $the_query->have_posts() ) :
		$he_entrado=false;
		while ($the_query->have_posts()) : $the_query->the_post();
			//elemento_listado_relacionado_custom($nombre);

			if(comprobar_marcado(get_the_ID(), $listado)){
				if(!$he_entrado){
					$he_entrado=true;
					echo "<h2>".$titulo."</h2>";
					echo "<ul class='".$relacionado."'>";
				}
				echo "<li><a href='".get_permalink()."'>".get_the_title()."</a></li>";
			}
		endwhile;

		if($datos_extra != '-1'){
				foreach (explode(",", extraer_custom_ID($id_original, $datos_extra)) as $dato){
					if($dato != "")echo "<li>".$dato."</li>";
				}
			}
		if($datos_extra != "-1" and $he_entrado){
			echo "</ul>";
		}

		wp_reset_postdata();


	else :
		echo "<p>". esc_html_e( 'Ups, no hay contenido aún...' ) ."</p>";
	endif;

}

add_shortcode('listar_custom_relacionado', 'listar_custom_relacionado_funcion');

function listar_custom_relacionado_funcion_id($atts){ //NO ESTA adaptada a DIVI

	extract(shortcode_atts(array(
		'relacionado'	=>	'autor',
		'cantidad'		=>	-1,
		'relacion'		=>	'autores_publicacion',
		'id_original'	=>	'-1',
		'datos_extra'	=>	'-1',
		'listado_relacionado'	=> -1,
		'titulo'		=>	'este es el título',
		'post_status'		=>	'publish,',
	), $atts));

	$estados_listados = explode(",", $post_status."," );

	if($id_original=="-1")$id_original=get_the_ID();



	if($orderby == 'title') $order = 'DESC';

	$args = array(
		'post_type'	=>	$relacionado,
		'posts_per_page'	=>	$cantidad,
		'post_status'		=>	$estados_listados,
	);

	$the_query = new WP_Query( $args );
	if ( $the_query->have_posts() ) :
		$he_entrado=false;
		while ($the_query->have_posts()) : $the_query->the_post();
			//elemento_listado_relacionado_custom($nombre);


			$listado = extraer_custom_ID(get_the_ID(), $listado_relacionado);

			if(comprobar_marcado($id_original, $listado)){
				if(!$he_entrado){
					$he_entrado=true;
					echo "<h2>".$titulo."</h2>";
					echo "<ul class='".$relacionado."'>";
				}
				echo "<li><a href='".get_permalink()."'>".get_the_title()."</a></li>";
			}

		endwhile;

	if($datos_extra != '-1'){
				foreach (explode(",", extraer_custom_ID($id_original, $datos_extra)) as $dato){
					if($dato != "")echo "<li>".$dato."</li>";
				}
			}
		wp_reset_postdata();
		echo "</ul>";
		if($datos_extra != '-1'){
				foreach (explode(",", extraer_custom_ID($id_original, $datos_extra)) as $dato){
					if($dato != "")echo "<li>".$dato."</li>";
				}
			}
		if($datos_extra != "-1" and $he_entrado){
			echo "</ul>";
		}

		wp_reset_postdata();

	else :
		echo "<p>". esc_html_e( 'Ups, no hay contenido aún...' ) ."</p>";
	endif;

}

add_shortcode('listar_custom_relacionado_id', 'listar_custom_relacionado_funcion_id');

function mostrar_custom_funcion($atts){
	extract(shortcode_atts(array(
		'nombre' 	=> 'entradilla',
		'titulo'	=>	'',
	), $atts));
	$texto = extraer_custom($nombre);
	if($texto!="")echo "<h2>".$titulo."</h2>".$texto;
}
add_shortcode('mostrar_custom', 'mostrar_custom_funcion');

function extraer_custom($nombre) {
	$meta = get_post_meta( get_the_ID(), $nombre);
	if($meta[0]!= "") {
		return $meta[0];
	}
}

function extraer_custom_ID($id_post, $nombre) {
	$meta = get_post_meta( $id_post, $nombre);
	if($meta[0]!= "") {
		return $meta[0];
	}
}


if ( ! function_exists( 'iniciar_custom' ) ):

function iniciar_custom() {
/**
 * Definimos el array como global para poder acceder al no pasarlo como argumento
 */
	global $argumentos;

	foreach ($argumentos as $argumento) {
		if ($argumento["nombre_custom"] != "page") {

			$labels = array(
				'name' => _x( $argumento["label"], 'post type general name' )
			);

			$args = array(
				'labels' => $labels,
				'public' => true,
				'supports' => array( 'title', 'revisions', 'custom-fields'),
				//'taxonomies' => array('category') si lo quieres meter en las categorías globales
			);

			if($argumento["editor"]){array_push($args['supports'], "editor");}

			if($argumento["imagen_destacada"]){array_push($args['supports'], "thumbnail");}

			//if($argumento["mostrar_custom"]){array_push($args['supports'], "custom-fields");}

			if($argumento["resumen"]){array_push($args['supports'], "excerpt");}

			register_post_type( $argumento["nombre_custom"], $args ); /* Registramos y a funcionar */
		}
	}
}
endif;



if ( ! function_exists( 'add_custom_metaboxes' ) ):

function add_custom_metaboxes() {
/**
 * Definimos el array como global para poder acceder al no pasarlo como argumento
 */
 global $argumentos;

 foreach($argumentos as $argumento) {
	 add_meta_box (
		 'oshito_meta_'. $argumento["nombre_custom"],
		 'Metabox por Oshito',
		 'oshito_metabox',							// Function that fills the box with the desired content. The function should echo its output.
		 $argumento["nombre_custom"],
		 'normal',
		 'default',
		 $argumento											// Data that should be set as the $args property of the box array
		);
	}
}
endif;



if ( ! function_exists( 'oshito_metabox' ) ):

function oshito_metabox( $post, $argumento ) {

	$output = '';

	if( ! is_null($argumento['args']['metabox']) ) {

		//var_dump($argumento['args']);
		foreach ($argumento['args']['metabox'] as $meta) {

			$output .= "<div>";


			switch ($meta["tipo"]) {
			    case "texto_simple":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
			        $output .= "<input name='". $meta["nombre"] ."' type='text' id='". $meta["nombre"] ."' size='80' value='";
							$output .= get_post_meta($post->ID, $meta["nombre"], true);
							$output .= "'>";
			        break;

			    case "texto_lineas":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
							$output .= "<textarea name='". $meta["nombre"] ."' id='". $meta["nombre"] ." rows='5' cols='80'>";
							$output .= get_post_meta($post->ID, $meta["nombre"], true);
							$output .= "</textarea>";
			        break;

			    case "texto_complejo":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
							campo_editor_wordpress($post, $meta["nombre"]);
			        break;

			    case "imagen":
			        campo_imagen_wordpress($post, $meta["nombre"], $meta["descripcion"]);
			        break;

			    case "seleccion":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
							$seleccionada = get_post_meta($post->ID, $meta["nombre"], true);
							//$output .= $seleccionada;
							$output .= "<select name='". $meta["nombre"] ."' id='". $meta["nombre"] ."'>";
							foreach ($meta['opciones'] as $opcion) {
								 $output .= "<option value='". $opcion["valor"] ."'";
								 if ($seleccionada == $opcion["valor"])	$output .= " selected='selected'";
								 $output .= ">". $opcion["descripcion"] ."</option>";
							}
							$output .= "</select>";
			        break;

					case "relacionados":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
							$output .= mostrar_relacionados($meta["custom_relacionado"], $meta["nombre"], get_post_meta($post->ID, $meta["nombre"], true), $meta["unico"]);
							break;

					case "categoria_relacionada":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
							$output .= mostrar_categorias_custom($meta["custom"], $meta["unico"]);
							break;

					case "direccion_maps":
							$output .= "<h2>". $meta["descripcion"] ."</h2>";
							$output .= "<p>Localidad: <input name='". $meta["nombre"]."_localidad" ."' type='text' id='". $meta["nombre"]."_localidad" ."' size='60' value='";
							$output .= get_post_meta($post->ID, $meta["nombre"]."_localidad", true);
							$output .= "' onchange='mapa.getCoords()'></p>";

							$output .= "<p>Dirección: <input name='". $meta["nombre"] ."' type='text' id='". $meta["nombre"] ."' size='60' value='";
							$output .= get_post_meta($post->ID, $meta["nombre"], true);
							$output .= "' onchange='mapa.getCoords()'></p>";

							$output .= "<p>Información Burbuja: <input name='". $meta["nombre"]."_info_burbuja" ."' type='text' id='". $meta["nombre"]."_info_burbuja" ."' size='60' value='";
							$output .= get_post_meta($post->ID, $meta["nombre"]."_info_burbuja", true);
							$output .= "'></p>";

							$output .= "<p>Latitud: <input name='". $meta["nombre"]."_latitud" ."' type='text' id='". $meta["nombre"]."_latitud" ."' size='20' value='";
							$output .= get_post_meta($post->ID, $meta["nombre"]."_latitud", true);
							$output .= "' readonly='readonly'> ";

							$output .= "Longitud: <input name='". $meta["nombre"]."_longitud" ."' type='text' id='". $meta["nombre"]."_longitud" ."' size='20' value='";
							$output .= get_post_meta($post->ID, $meta["nombre"]."_longitud", true);
							$output .= "' readonly='readonly'></p>";

							$output .= campo_mapa($meta["nombre"], true);

							break;
			}

			$output .= '</div>';

		}
	}
	echo $output;
}
endif;


/**
 *
 * Guarda nuestros custom metabox.
 *
 */
function oshito_guardar_meta( $post_id ){
	global $argumentos;
		foreach($argumentos as $argumento) {
			if ( ! is_null($argumento["metabox"]) ) {
				foreach ($argumento["metabox"] as $meta) {
					switch ($meta["tipo"]) {
						case 'relacionados':
							$relacionados = "";
							foreach($_POST[$meta["nombre"]] as $relacionado) $relacionados.=$relacionado.',';
							update_post_meta( $post_id, $meta["nombre"], $relacionados);
							break;

						case 'direccion_maps':
							update_post_meta( $post_id, $meta["nombre"], $_POST[$meta["nombre"]]);
							update_post_meta( $post_id, $meta["nombre"]."_localidad", $_POST[$meta["nombre"]."_localidad"]);
							update_post_meta( $post_id, $meta["nombre"]."_latitud", $_POST[$meta["nombre"]."_latitud"]);
							update_post_meta( $post_id, $meta["nombre"]."_longitud", $_POST[$meta["nombre"]."_longitud"]);
							update_post_meta( $post_id, $meta["nombre"]."_info_burbuja", $_POST[$meta["nombre"]."_info_burbuja"]);
							break;

						default:
							update_post_meta( $post_id, $meta["nombre"], $_POST[$meta["nombre"]]);
							break;

					}
				}
			}
		}

}

function campo_mapa($campo_direccion){
	ob_start();

	//hay que hacer una función para mostrar el mapa y usarla tanto aquí como para un shortcode
	?>
	<script type="text/javascript" src="https://maps.google.com/maps/api/js?key=AIzaSyCEthvnbnRYYcoMN3KlFpNfbwKaIjLJsug&callback=initMap"></script>

	<script>

 	mapa = {
		map : false,


	 initMap : function() {

	 // Creamos un objeto mapa y especificamos el elemento DOM donde se va a mostrar.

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


 	// función que se ejecuta al actualizar el input direccion
 	getCoords : function()
 	{
		// Creamos el marcador
		mapa.marker = new google.maps.Marker({
		position: {lat: 43.2686751, lng: -2.9340005},
		draggable: false
		});

		// Le asignamos el mapa a los marcadores.
		 mapa.marker.setMap(mapa.map);

 		// Creamos el objeto geodecoder
 	 var geocoder = new google.maps.Geocoder();

 	 address = document.getElementById('<?php echo $campo_direccion."_localidad" ?>').value + ", " +document.getElementById('<?php echo $campo_direccion ?>').value;

 	 if(address!='')
 	 {
 		// Llamamos a la función geodecode pasandole la dirección que hemos introducido en la caja de texto.
 	 geocoder.geocode({ 'address': address}, function(results, status)
 	 {
 		 if (status == 'OK')
 		 {
 	// Mostramos las coordenadas obtenidas en el p con id coordenadas
		 document.getElementById("<?php echo $campo_direccion."_latitud" ?>").value=results[0].geometry.location.lat();
		 document.getElementById("<?php echo $campo_direccion."_longitud" ?>").value=results[0].geometry.location.lng();


 	// Posicionamos el marcador en las coordenadas obtenidas
 		 mapa.marker.setPosition(results[0].geometry.location);
 	// Centramos el mapa en las coordenadas obtenidas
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

	$output = ob_get_contents();

	ob_end_clean();

	return $output;
}

function mostrar_mapa_funcion( $atts ) {
	extract(shortcode_atts(array(
		'campo_direccion' => 'direccion',
		'listar'					=>	'',
	), $atts));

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

	    // Display a map on the web page
	    map = new google.maps.Map(document.getElementById("mapCanvas"), mapOptions);
	    map.setTilt(50);

	    // Multiple markers location, latitude, and longitude
			/*
	    var markers = [
	        ['Brooklyn Museum, NY', 40.671531, -73.963588, 'información 1', 'enlace'],
	        ['Brooklyn Public Library, NY', 40.672587, -73.968146, 'este es el segundo cuerpo', 'enlace'],
	        ['Prospect Park Zoo, NY', 40.665588, -73.965336, 'esto es la información del tercero', 'enlace']
	    ];*/
			var markers = [
			<?php
			if($listar == ''):
				echo "['".get_the_title()."', ".extraer_custom($campo_direccion."_latitud").", ".extraer_custom($campo_direccion."_longitud").", '".extraer_custom($campo_direccion."_info_burbuja")."', '".get_the_permalink()."'],";
			else:
				$args = array(
					'post_type' => $listar,
				);
				$puntos_mapa = new WP_Query( $args );
				if ( $puntos_mapa->have_posts() ) {
					while ( $puntos_mapa->have_posts() ) {
						$puntos_mapa->the_post();
						echo "['".get_the_title()."', ".extraer_custom($campo_direccion."_latitud").", ".extraer_custom($campo_direccion."_longitud").", '".extraer_custom($campo_direccion."_info_burbuja")."', '".get_the_permalink()."'],";
					}
					/* Restore original Post Data */
					wp_reset_postdata();
				}
			endif;
			?>
		];

	    // Add multiple markers to map
	    var infoWindow = new google.maps.InfoWindow(), marker, i;

	    // Place each marker on the map
	    for( i = 0; i < markers.length; i++ ) {
	        var position = new google.maps.LatLng(markers[i][1], markers[i][2]);
	        bounds.extend(position);
	        marker = new google.maps.Marker({
	            position: position,
	            map: map,
	            title: markers[i][0]
	        });

	        // Add info window to marker
	        google.maps.event.addListener(marker, 'click', (function(marker, i) {
	            return function() {
	                infoWindow.setContent('<div class="burbuja"><h4>' + markers[i][0] + '</h4>' + markers[i][3] + '<br/><a href="' + markers[i][4] + '">más información</a>' + '</div>');
	                infoWindow.open(map, marker);
	            }
	        })(marker, i));

	        // Center the map to fit all markers on the screen
	        map.fitBounds(bounds);
	    }

	    // Set zoom level
	    var boundsListener = google.maps.event.addListener((map), 'bounds_changed', function(event) {
	        this.setZoom(14);
	        google.maps.event.removeListener(boundsListener);
	    });

	}
	// Load initialize function
	google.maps.event.addDomListener(window, 'load', initMap);
	</script>

<div id="mapCanvas" style="height:300px;width:500px;></div>
<?php

	$output = ob_get_contents();

	ob_end_clean();

	return $output;

}

add_shortcode( 'mostrar_mapa', 'mostrar_mapa_funcion' );


if ( ! function_exists( 'mostrar_categorias_custom' ) ):
/**
 * Muestra una select con otro custom post type que queremos relacionar
 *
 * @param string $custom_relacionado		El custom post type que queremos realcionar
 * @param string $meta_nombre						El nombre del campo que vamos a utilizar para relacionar
 *
 * @return string
 */
function mostrar_relacionados($custom_relacionado, $meta_nombre, $lista, $unico) {
	$args = array(
       'post_type' => $custom_relacionado,
       'posts_per_page' => -1,
       'orderby' => 'title',
       'order' => 'ASC',
   );
	$consulta = new WP_Query( $args );
	//poner un if para por si no hay nada
	if(!$unico)$multiple="multiple='yes'";
	$output .= "<p><select ".$multiple." name='". $meta_nombre ."[]' id='". $meta_nombre ."'>";
	while ( $consulta->have_posts($post_id, $lista) ) : $consulta->the_post();

		$output .= "<option value='".get_the_ID()."' ";
		if(comprobar_marcado(get_the_ID(), $lista))$output .= "selected='selected'";
		$output .= ">". get_the_title() ."</option>";
	endwhile;
	$output .= "</select></p>";

	return $output;
}
endif;


if ( ! function_exists( 'mostrar_categorias_custom' ) ):
/**
 * Muestra una select con las categorias de un tipo de post
 *
 * @param string $custom								El custom post type que queremos listar sus categorias
 *
 * @return string
 */


 // ME QUEDO AQUI, NO SE POR QUE FUNCIONA AUNQUE FUNCIONA
function mostrar_categorias_custom($custom, $unico) {
		$args=array(

		  'public'   => true,
		  '_builtin' => false
		);
		$salida = 'names'; // or objects
		$operator = 'and';
		$taxonomies=get_taxonomies($args,$salida,$operator);
		if  ($taxonomies) {
		  foreach ($taxonomies  as $taxonomy ) {
				$terms = get_terms([
		    'taxonomy' => $taxonomy,
		    'hide_empty' => false,
		]);
		        foreach ( $terms as $term) {
		        $output .= $term->name . ", ";

		                }
		              }
		            }

			return $output;
		}
endif;


if ( ! function_exists( 'comprobar_marcado' ) ):
/**
 * Comprueba si el custom post type relacionado ya estaba seleccionado
 *
 * @param string $id				El value del custom relacionado
 * @param string $lista			La lista de valores del custom
 *
 * @return string
 */
function comprobar_marcado($id, $lista) {
	foreach(explode(",", $lista) as $elemento)
	 	if($elemento==$id) return true;
}
endif;



function crear_taxonomias_propias() {
	global $argumentos;

	foreach($argumentos as $argumento){
		 if($argumento["taxonomia_propia"] != ""):
		 register_taxonomy(
		 	$argumento["taxonomia_propia"]["nombre"],
			$argumento["nombre_custom"],
		 	array(
		 		'label' => $argumento["taxonomia_propia"]["descripcion"],
		 		'hierarchical' => true,
		 	)
		 );

		 endif;

		 if($argumento["tag_propio"] != ""):
		 register_taxonomy(
		 	$argumento["tag_propio"]["nombre"],
		 	$argumento["nombre_custom"],
		 	array(
		 		'label' => $argumento["tag_propio"]["descripcion"],
		 		'hierarchical' => true,
		 	)
		 );


		endif;
	}
}


/**
 *
 * Crea un textarea WYSIWYG
 *
 */
function campo_editor_wordpress($post, $variable) {
    $contenido = get_post_meta($post->ID, $variable, TRUE);
    if (!$contenido) $contenido = '';
    wp_editor( $contenido, $variable, array('textarea_rows' => '10', 'media_buttons' => true));
}

function campo_imagen_wordpress($post, $variable, $texto_boton){
    $stored_meta = get_post_meta( $post->ID ); ?>

    <p>
	<img style="max-width:200px;height:auto;" id="<?php echo $variable; ?>-preview" src="<?php  if ( isset ( $stored_meta[$variable] ) ){ echo $stored_meta[$variable][0]; } ?>" />
        <input type="button" id="<?php echo $variable; ?>-button" class="button" value="<?php echo $texto_boton; ?>" />
        <input type="text" name="<?php echo $variable; ?>" id="<?php echo $variable; ?>" class="<?php echo $variable; ?>" value="<?php  if ( isset ( $stored_meta[$variable] ) ){ echo $stored_meta[$variable][0]; } ?>" style="visibility:hidden"/>
    </p>
<script>
jQuery('#<?php echo $variable; ?>-button').click(function() {
    var send_attachment_bkp = wp.media.editor.send.attachment;
    wp.media.editor.send.attachment = function(props, attachment) {
			jQuery('#<?php echo $variable; ?>').val(attachment.url);
			jQuery('#<?php echo $variable; ?>-preview').attr('src',attachment.url);
			wp.media.editor.send.attachment = send_attachment_bkp;
    }
    wp.media.editor.open();
    return false;
});
</script>
<?php
	}


if ( ! function_exists( 'crear_custom' ) ):
/**
 * Una vez creadas nuestras funciones, las llamamos todas
 */
function crear_custom($argumentos) {
	add_action('init', 'iniciar_custom', 10, 99);
	add_action('add_meta_boxes', 'add_custom_metaboxes');
	add_action('new_to_publish', 'oshito_guardar_meta', 10, 2);
	add_action('save_post', 'oshito_guardar_meta', 10, 2);
	add_action('init', 'crear_taxonomias_propias', 10, 99);
}
endif;

function eliminar_proyectos_divi() {

	add_filter( 'et_project_posttype_args', 'mytheme_et_project_posttype_args', 10, 1 );
	function mytheme_et_project_posttype_args( $args ) {
		return array_merge( $args, array(
			'public'              => false,
			'exclude_from_search' => false,
			'publicly_queryable'  => false,
			'show_in_nav_menus'   => false,
			'show_ui'             => false
		));
	}
}


/* EJEMPLO USO */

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



?>
