<?php
/**
 * Clase de configuración centralizada del plugin.
 *
 * Responsabilidad única: derivar todos los identificadores del plugin
 * (handles de assets, claves de BD, slugs de menú, text domain, nonces,
 * cron hooks, objeto JS) a partir del slug definido en plugin.config.php.
 *
 * Esta clase se carga MANUALMENTE (require_once) en plugin.php y en
 * uninstall.php antes de que el autoloader esté activo.
 *
 * ── TABLA DE DERIVACIONES ────────────────────────────────────────────────────
 *  slug       → "subasta-platense"      (configurado en plugin.config.php)
 *  prefix     → "subasta_platense"      (slug con guiones reemplazados por _)
 *  text_domain→ "subasta-platense"      (= slug, convención de WP)
 *  asset()    → "subasta-platense-{n}"  (slug + nombre del asset)
 *  option()   → "subasta_platense_{k}"  (prefix + clave)
 *  nonce()    → "subasta_platense_{n}"  (prefix + nombre)
 *  cron_hook()→ "subasta_platense_{n}"  (prefix + nombre)
 *  menu_slug()→ "subasta-platense-{p}"  (slug + página)
 *  options_group() → "subasta_platense_options_group"
 *  js_object()     → "SubastaPlatenseAdmin"   (namespace_root + "Admin")
 *  shortcode()     → "subasta_platense"       (= prefix)
 * ─────────────────────────────────────────────────────────────────────────────
 */

declare( strict_types=1 );

namespace SubastaPlatense\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Config {

	/** @var array<string,string> Datos cargados desde plugin.config.php */
	private static array $cfg = [];

	private static string $file = '';

	// ── Inicialización ────────────────────────────────────────────────────────


	public static function init( array $cfg, string $plugin_file = '' ): void {
		if ( ! empty( self::$cfg ) ) {
			return; // Evitar doble inicialización
		}

		if ( empty( $cfg['slug'] ) ) {
			throw new \RuntimeException( '[Config] El "slug" es obligatorio en plugin.config.php.' );
		}

		self::$cfg  = $cfg;
		self::$file = $plugin_file;
	}

	public static function slug(): string {
		return self::$cfg['slug'];
	}

	public static function name(): string {
		return self::$cfg['name'] ?? '';
	}

	public static function version(): string {
		return self::$cfg['version'] ?? '1.0.0';
	}

	public static function file(): string {
		return self::$file;
	}

	public static function dir(): string {
		return self::$file ? plugin_dir_path( self::$file ) : '';
	}

	public static function url(): string {
		return self::$file ? plugin_dir_url( self::$file ) : '';
	}

	public static function prefix(): string {
		return str_replace( '-', '_', self::slug() );
	}

	public static function text_domain(): string {
		return self::slug();
	}

	public static function namespace_root(): string {
		return str_replace( ' ', '', ucwords( str_replace( '-', ' ', self::slug() ) ) );
	}

	public static function asset( string $name ): string {
		return self::slug() . '-' . $name;
	}

	public static function option( string $key ): string {
		return self::prefix() . '_' . $key;
	}

	public static function nonce( string $name ): string {
		return self::prefix() . '_' . $name;
	}

	public static function cron_hook( string $name ): string {
		return self::prefix() . '_' . $name;
	}

	public static function menu_slug( string $page = 'settings' ): string {
		return self::slug() . '-' . $page;
	}

	public static function options_group(): string {
		return self::prefix() . '_options_group';
	}

	public static function js_object(): string {
		return preg_replace( '/[^a-zA-Z0-9]/', '', self::namespace_root() ) . 'Admin';
	}

	public static function shortcode(): string {
		return self::prefix();
	}
}
