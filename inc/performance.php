<?php
/**
 * WPO: limpieza del <head>, sin emojis, sin oEmbed, sin estilos innecesarios.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		// Emojis.
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );

		// Ruido en <head>.
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
	}
);

/** Sin wp-embed ni estilos clásicos en el frontend. */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_dequeue_script( 'wp-embed' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'wp-block-library-theme' );

		// Estilos comunes de bloques inline en lugar de un <link> que bloquea el renderizado.
		$styles = wp_styles();
		$common = ABSPATH . WPINC . '/css/dist/block-library/common.min.css';
		if ( isset( $styles->registered['wp-block-library'] ) && str_contains( (string) $styles->registered['wp-block-library']->src, 'common' ) && is_readable( $common ) ) {
			$styles->registered['wp-block-library']->src = false;
			wp_add_inline_style( 'wp-block-library', (string) file_get_contents( $common ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}
	},
	100
);

/** Sin feed de comentarios (no se usan comentarios). */
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/** Más presupuesto para estilos de bloque inline (menos peticiones bloqueantes). */
add_filter(
	'styles_inline_size_limit',
	function () {
		return 40000;
	}
);

/** Solo se cargan los estilos de los bloques realmente usados en cada página. */
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/** DNS prefetch de s.w.org (emojis) innecesario. */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'dns-prefetch' === $relation ) {
			$urls = array_filter(
				$urls,
				function ( $u ) {
					return ! str_contains( is_array( $u ) ? ( $u['href'] ?? '' ) : (string) $u, 's.w.org' );
				}
			);
		}
		return $urls;
	},
	10,
	2
);
