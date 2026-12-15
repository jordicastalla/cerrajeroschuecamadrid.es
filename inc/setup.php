<?php
/**
 * Configuración del tema, estilos (Critical CSS inline + main.css) y precarga de fuentes.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		remove_theme_support( 'core-block-patterns' );
		add_editor_style( array( 'assets/css/critical.min.css', 'assets/css/main.css' ) );
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'ccm', array( 'label' => 'Cerrajeros Chueca' ) );
		register_block_style(
			'core/button',
			array(
				'name'  => 'ccm-call',
				'label' => 'Llamada urgente (Coral)',
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'ccm-outline',
				'label' => 'Contorno carbón',
			)
		);
	}
);

/** Critical CSS inline en <head> + main.css cargado sin bloquear el renderizado. */
add_action(
	'wp_enqueue_scripts',
	function () {
		$critical = CCM_DIR . '/assets/css/critical.min.css';
		wp_register_style( 'ccm-critical', false, array(), CCM_VERSION );
		wp_enqueue_style( 'ccm-critical' );
		if ( is_readable( $critical ) ) {
			wp_add_inline_style( 'ccm-critical', (string) file_get_contents( $critical ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}
		$main = CCM_DIR . '/assets/css/main.css';
		wp_enqueue_style( 'ccm-main', get_theme_file_uri( 'assets/css/main.css' ), array(), (string) ( is_readable( $main ) ? filemtime( $main ) : CCM_VERSION ) );
	},
	20
);

/** main.css como preload + onload (no bloqueante) con <noscript> de respaldo. */
add_filter(
	'style_loader_tag',
	function ( $tag, $handle, $href ) {
		if ( 'ccm-main' !== $handle || is_admin() ) {
			return $tag;
		}
		$href = esc_url( $href );
		return '<link rel="preload" id="ccm-main-css" href="' . $href . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' .
			'<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";
	},
	10,
	3
);

/** Precarga de las fuentes críticas locales + theme-color + favicon de respaldo. */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'fraunces-var', 'plus-jakarta-sans-var' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( 'assets/fonts/' . $font . '.woff2' ) )
			);
		}
		echo '<meta name="theme-color" content="#1F4E5F">' . "\n";
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/img/favicon-32.png' ) ) );
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/favicon-180.png' ) ) );
		}
	},
	1
);

/**
 * Imágenes: width/height explícitos, srcset con la variante -600 y
 * carga prioritaria solo en el Hero (clase ccm-hero-img); lazy + async en el resto.
 */
function ccm_optimize_img_tag( $html ) {
	$p = new WP_HTML_Tag_Processor( $html );
	while ( $p->next_tag( 'img' ) ) {
		$src  = (string) $p->get_attribute( 'src' );
		$hero = false;
		$cls  = (string) $p->get_attribute( 'class' );
		if ( str_contains( $cls, 'ccm-hero-img' ) ) {
			$hero = true;
		}
		if ( preg_match( '#/assets/img/([a-z0-9\-]+)\.webp$#', $src, $m ) ) {
			$images = ccm_images();
			if ( isset( $images[ $m[1] ] ) ) {
				list( $w, $h ) = $images[ $m[1] ];
				if ( ! $p->get_attribute( 'width' ) ) {
					$p->set_attribute( 'width', (string) $w );
					$p->set_attribute( 'height', (string) $h );
				}
				if ( ! $p->get_attribute( 'srcset' ) ) {
					$set = array();
					foreach ( array( 600, 680, 800 ) as $vw ) {
						if ( is_readable( CCM_DIR . '/assets/img/' . $m[1] . '-' . $vw . '.webp' ) ) {
							$set[] = get_theme_file_uri( 'assets/img/' . $m[1] . '-' . $vw . '.webp' ) . ' ' . $vw . 'w';
						}
					}
					if ( $set ) {
						$set[] = ccm_img_url( $m[1] ) . ' ' . $w . 'w';
						$p->set_attribute( 'srcset', implode( ', ', $set ) );
						$p->set_attribute( 'sizes', $hero ? '(min-width: 1240px) 535px, (min-width: 900px) 42vw, calc(100vw - 40px)' : '(min-width: 1100px) 260px, (min-width: 700px) 45vw, calc(100vw - 72px)' );
					}
				}
			}
		}
		$p->set_attribute( 'decoding', $hero ? 'sync' : 'async' );
		if ( $hero ) {
			$p->set_attribute( 'loading', 'eager' );
			$p->set_attribute( 'fetchpriority', 'high' );
		} else {
			$p->set_attribute( 'loading', 'lazy' );
			$p->remove_attribute( 'fetchpriority' );
		}
	}
	return $p->get_updated_html();
}

add_filter(
	'render_block_core/image',
	function ( $html, $block ) {
		$cls = $block['attrs']['className'] ?? '';
		if ( str_contains( $cls, 'ccm-hero-img' ) ) {
			// Marca el <img> para que el procesador lo trate como Hero.
			$p = new WP_HTML_Tag_Processor( $html );
			if ( $p->next_tag( 'img' ) ) {
				$p->add_class( 'ccm-hero-img' );
			}
			$html = $p->get_updated_html();
		}
		return ccm_optimize_img_tag( $html );
	},
	20,
	2
);

add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block ) {
		if ( str_contains( $block['attrs']['className'] ?? '', 'ccm-hero-img' ) ) {
			$p = new WP_HTML_Tag_Processor( $html );
			if ( $p->next_tag( 'img' ) ) {
				$p->add_class( 'ccm-hero-img' );
			}
			$html = $p->get_updated_html();
		}
		return ccm_optimize_img_tag( $html );
	},
	20,
	2
);
