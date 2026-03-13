<?php
/**
 * Vista del shortcode [subasta_platense]..
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// ── VISTA DEL SHORTCODE ───────────────────────────────────────────────────────
// Este archivo es el HTML que se renderiza cuando el shortcode se ejecuta.
// Podés modificar o reemplazar todo el contenido de abajo según tu necesidad.
//
// Variables disponibles (vienen de Frontend::render_shortcode()):
//   $atts['title'] → título del shortcode
//   $atts['color'] → color en formato hex
//   $content       → contenido encerrado entre las etiquetas del shortcode
//
// Ejemplos de uso:
//   - Mostrar un template de Elementor:
//       echo do_shortcode( '[elementor-template id="24637"]' );
//   - Mostrar HTML propio con los atributos del shortcode
//   - Combinar ambos según lógica condicional en Frontend.php
// ─────────────────────────────────────────────────────────────────────────────
?>
<div class="subasta-platense-wrapper" style="color: <?php echo esc_attr( $atts['color'] ); ?>;">
	<!-- <?php echo do_shortcode('[elementor-template id="24637"]'); ?> -->
	 <p>Tenemos productos categoría subasta</p>
</div>
