<?php
/**
 * Frontend del plugin (sitio público).
 *
 *  - register_assets()  : registra CSS/JS pero NO los encola todavía.
 *  - render_shortcode() : procesa el shortcode y encola los assets sólo si se usa.
 */

declare(strict_types=1);

namespace SubastaPlatense\Frontend;

use SubastaPlatense\Core\Config;

if (!defined('ABSPATH')) {
    exit;
}

class Frontend
{

    /**
     * Flag para evitar encolar assets múltiples veces si hay varios shortcodes.
     */
    private static bool $assets_enqueued = false;

    /**
     * Registra CSS y JS en el frontend sin cargarlos aún.
     * Hook: wp_enqueue_scripts
     */
    public function register_assets(): void
    {
        wp_register_style(
            Config::asset('public'),
            Config::url() . 'assets/css/public.css',
            [],
            Config::version()
        );

        wp_register_script(
            Config::asset('public'),
            Config::url() . 'assets/js/public.js',
            ['jquery'],
            Config::version(),
            true
        );
    }

    /**
     * Procesa el shortcode y encola los assets bajo demanda.
     *
     * @param array|string $atts    Atributos del shortcode.
     * @param string       $content Contenido encerrado.
     * @return string               HTML resultante.
     */
    public function render_shortcode($atts, string $content = ''): string
    {
        // Encolar assets registrados sólo cuando el shortcode está presente en la página.
        if (!self::$assets_enqueued) {
            wp_enqueue_style(Config::asset('public'));
            wp_enqueue_script(Config::asset('public'));
            self::$assets_enqueued = true;
        }

        // ── LÓGICA PERSONALIZADA ──────────────────────────────────────────────
        // 1. Traemos las opciones que el cliente guardó en el panel de WordPress
        $options = get_option(Config::option('settings'));

        // 2. Buscamos el valor del panel. Si el cliente lo dejó vacío por error, usamos 171.
        $category_id = !empty($options['example_field']) ? (int) $options['example_field'] : 171;

        $query = new \WP_Query([
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'tax_query' => [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $category_id,
                ]
            ],
            'meta_query' => [
                [
                    'key' => '_yith_auction_to', // El campo exacto de YITH Auction
                    'value' => time(),           // La función de PHP que saca el Timestamp de este segundo
                    'compare' => '>',            // Solo trae productos donde la fecha de fin sea MAYOR a hoy
                    'type' => 'NUMERIC'         // WordPress va a comparar números, no letras
                ]
            ],
        ]);

        $has_products = $query->have_posts();
        wp_reset_postdata();

        if (!$has_products) {
            return 'No hay productos en subasta';
        }
        // ─────────────────────────────────────────────────────────────────────

        $atts = shortcode_atts(
            [
                'title' => __('Hola desde Subasta Platense', Config::text_domain()),
                'color' => '#000000',
            ],
            $atts,
            Config::shortcode()
        );

        // Sanitización de atributos
        $atts['title'] = sanitize_text_field($atts['title']);
        $atts['color'] = sanitize_hex_color($atts['color']) ?: '#000000';

        ob_start();
        include Config::dir() . 'views/frontend/shortcode.php';
        return ob_get_clean();
    }

    /**
     * Filtra las subastas vencidas en los widgets de Elementor
     * que tengan el Query ID: "filtrar_vencidas"
     */
    public function filtrar_subastas_vencidas_elementor($query)
    {
        // Obtenemos los filtros que ya tenga Elementor
        $meta_query = $query->get('meta_query');
        if (!$meta_query) {
            $meta_query = [];
        }

        // Le inyectamos tu validación de tiempo
        $meta_query[] = [
            'key' => '_yith_auction_to',
            'value' => time(),
            'compare' => '>',
            'type' => 'NUMERIC',
        ];

        // Guardamos los nuevos filtros
        $query->set('meta_query', $meta_query);
    }
}
