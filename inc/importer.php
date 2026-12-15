<?php
/**
 * Importador de contenido inicial: crea (solo si faltan) las 8 páginas con su H1, Title y
 * Meta Description, los 3 artículos del blog, la portada estática, la página de entradas,
 * los enlaces permanentes /%postname%/ y el patrón sincronizado «NAP Contacto».
 * Se ejecuta al activar el tema y desde Apariencia → Contenido Chueca.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

/** Contenido de un patrón del tema (/patterns/{slug}.php) sin la cabecera PHP. */
function ccm_pattern_content( $slug ) {
	$file = CCM_DIR . '/patterns/' . $slug . '.php';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( (string) ob_get_clean() );
}

function ccm_import_content() {
	$created = array();
	$ids     = array();

	// Patrón sincronizado (wp_block) «NAP Contacto»: las páginas lo referencian con core/block.
	$nap = get_page_by_path( 'nap-contacto', OBJECT, 'wp_block' );
	$nap_id = $nap ? $nap->ID : wp_insert_post(
		array(
			'post_type'    => 'wp_block',
			'post_status'  => 'publish',
			'post_title'   => 'NAP Contacto · Cerrajeros Chueca',
			'post_name'    => 'nap-contacto',
			'post_content' => ccm_pattern_content( 'nap-contacto' ),
		)
	);
	if ( ! $nap ) {
		$created[] = 'Patrón sincronizado NAP Contacto';
	}
	$nap_ref = ( $nap_id && ! is_wp_error( $nap_id ) ) ? '<!-- wp:block {"ref":' . (int) $nap_id . '} /-->' : '';

	foreach ( ccm_pages() as $slug => $p ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( 'inicio' === $slug && ! $existing && (int) get_option( 'page_on_front' ) ) {
			$existing = get_post( (int) get_option( 'page_on_front' ) );
		}
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$content = '';
		foreach ( $p['pattern'] as $pattern ) {
			$content .= ccm_pattern_content( $pattern ) . "\n\n";
		}
		if ( $nap_ref ) {
			$content = str_replace( '<!-- wp:pattern {"slug":"ccm/nap-contacto"} /-->', $nap_ref, $content );
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $p['title'],
				'post_name'    => $slug,
				'post_content' => trim( $content ),
				'meta_input'   => array(
					'_ccm_custom_h1' => $p['h1'],
					'_ccm_seo_title' => $p['seo'],
					'_ccm_seo_desc'  => $p['desc'],
				),
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
			$created[]    = $p['title'];
		}
	}

	if ( 'posts' === get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		if ( ! empty( $ids['inicio'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['inicio'] );
		}
	}
	if ( ! get_option( 'page_for_posts' ) && ! empty( $ids['blog'] ) ) {
		update_option( 'page_for_posts', $ids['blog'] );
	}
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	// Categoría del blog.
	$cat = term_exists( 'Seguridad en Chueca', 'category' );
	if ( ! $cat ) {
		$cat = wp_insert_term( 'Seguridad en Chueca', 'category', array( 'slug' => 'seguridad-chueca' ) );
	}
	$cat_id = is_array( $cat ) ? (int) $cat['term_id'] : 0;

	$posts = require CCM_DIR . '/inc/content/posts.php';
	foreach ( $posts as $i => $post ) {
		if ( get_page_by_path( $post['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $post['title'],
				'post_name'     => $post['slug'],
				'post_excerpt'  => $post['excerpt'],
				'post_content'  => $post['content'],
				'post_category' => $cat_id ? array( $cat_id ) : array(),
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( 3 - $i ) * DAY_IN_SECONDS ),
				'meta_input'    => array(
					'_ccm_seo_title' => $post['seo'],
					'_ccm_seo_desc'  => $post['desc'],
				),
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			$created[] = $post['title'];
		}
	}

	update_option( 'ccm_content_imported', CCM_VERSION );
	return $created;
}

add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'ccm_content_imported' ) && current_user_can( 'manage_options' ) ) {
			ccm_import_content();
		}
	}
);

add_action(
	'admin_menu',
	function () {
		add_theme_page( 'Contenido Chueca', 'Contenido Chueca', 'manage_options', 'ccm-content', 'ccm_import_page' );
	}
);

function ccm_import_page() {
	$created = null;
	if ( isset( $_POST['ccm_import'] ) && check_admin_referer( 'ccm_import' ) && current_user_can( 'manage_options' ) ) {
		$created = ccm_import_content();
	}
	echo '<div class="wrap"><h1>Contenido inicial · Cerrajeros Chueca Madrid</h1>';
	echo '<p>Crea las páginas, el blog con sus 3 artículos y el patrón sincronizado NAP <strong>solo si no existen</strong> (por slug). No sobrescribe nada.</p>';
	if ( null !== $created ) {
		echo '<div class="notice notice-success"><p>' . ( $created ? 'Creado: ' . esc_html( implode( ', ', $created ) ) : 'Todo el contenido ya existía.' ) . '</p></div>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'ccm_import' );
	echo '<p><button class="button button-primary" name="ccm_import" value="1">Crear contenido que falte</button></p></form></div>';
}
