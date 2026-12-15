<?php
/**
 * Bloques dinámicos del tema: H1 de cartela, navegación y migas de pan.
 * También expuestos como shortcodes: [ccm_page_h1] y [ccm_breadcrumbs].
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

/**
 * Texto del H1 del contexto actual.
 * Páginas/entradas: meta _ccm_custom_h1 o, si está vacío, get_the_title().
 */
function ccm_get_h1_text() {
	if ( is_front_page() || is_home() || is_singular() ) {
		$id = 0;
		if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
			$id = (int) get_option( 'page_on_front' );
		} elseif ( is_home() ) {
			$id = (int) get_option( 'page_for_posts' );
		} elseif ( is_singular() ) {
			$id = (int) get_queried_object_id();
		}
		if ( $id ) {
			$custom = trim( (string) get_post_meta( $id, '_ccm_custom_h1', true ) );
			return '' !== $custom ? $custom : get_the_title( $id );
		}
		$data = ccm_page_data();
		return $data ? $data['h1'] : get_bloginfo( 'name' );
	}
	if ( is_404() ) {
		return 'Página no encontrada · Cerrajeros Chueca 24h';
	}
	if ( is_search() ) {
		/* translators: %s: término buscado. */
		return sprintf( 'Resultados de búsqueda: %s', get_search_query() );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false ) . ' · Blog de cerrajería en Chueca';
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}
	return get_bloginfo( 'name' );
}

/** Banda superior «Cartela de galería» con el único <h1> de la página. */
function ccm_render_page_h1() {
	return '<div class="ccm-cartela"><h1 class="ccm-cartela__title">' . esc_html( ccm_get_h1_text() ) . '</h1></div>';
}

/** Rastro de migas de pan: lista de [nombre, url]. Compartido con el JSON-LD. */
function ccm_breadcrumb_trail() {
	$trail = array( array( 'Inicio', home_url( '/' ) ) );
	if ( is_front_page() ) {
		return $trail;
	}
	$blog_id  = (int) get_option( 'page_for_posts' );
	$blog_url = $blog_id ? get_permalink( $blog_id ) : home_url( '/blog/' );
	$blog     = $blog_id ? get_the_title( $blog_id ) : 'Blog';

	if ( is_home() ) {
		$trail[] = array( $blog, $blog_url );
	} elseif ( is_page() ) {
		$id = get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $anc ) {
			$trail[] = array( get_the_title( $anc ), get_permalink( $anc ) );
		}
		$trail[] = array( get_the_title( $id ), get_permalink( $id ) );
	} elseif ( is_singular( 'post' ) ) {
		$trail[] = array( $blog, $blog_url );
		$trail[] = array( get_the_title(), get_permalink() );
	} elseif ( is_archive() ) {
		$trail[] = array( $blog, $blog_url );
		$trail[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_search() ) {
		$trail[] = array( 'Búsqueda', '' );
	} elseif ( is_404() ) {
		$trail[] = array( 'Página no encontrada', '' );
	}
	return $trail;
}

/** HTML de las migas de pan (no se muestran en la Home). */
function ccm_render_breadcrumbs() {
	if ( is_front_page() ) {
		return '';
	}
	$trail = ccm_breadcrumb_trail();
	$last  = count( $trail ) - 1;
	$html  = '<nav class="ccm-breadcrumbs" aria-label="Migas de pan"><ol>';
	foreach ( $trail as $i => $crumb ) {
		if ( $i === $last ) {
			$html .= '<li aria-current="page">' . esc_html( $crumb[0] ) . '</li>';
		} else {
			$html .= '<li><a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a></li>';
		}
	}
	return $html . '</ol></nav>';
}

/** Barra de navegación Azul Petróleo (sin JS: menú móvil con Popover API nativa). */
function ccm_render_header_nav() {
	$current = untrailingslashit( strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ), '?' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$link    = function ( $path, $label, $extra = '' ) use ( $current ) {
		$url  = home_url( $path );
		$here = ! str_contains( $path, '#' ) && untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) === $current;
		return '<a href="' . esc_url( $url ) . '"' . ( $here ? ' aria-current="page"' : '' ) . $extra . '>' . $label . '</a>';
	};
	$sub = '';
	foreach ( ccm_services() as $slug => $s ) {
		$sub .= '<li>' . $link( '/' . $slug . '/', esc_html( $s[0] ) . ' en Chueca' ) . '</li>';
	}
	$html  = '<div class="ccm-nav"><div class="ccm-nav__in">';
	$html .= '<a class="ccm-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ccm_logo_img( 56 ) . '<span class="ccm-brand__name">Cerrajeros Chueca<span class="ccm-brand__sub">Madrid · 24h</span></span></a>';
	$html .= '<button class="ccm-menu-btn" type="button" popovertarget="ccm-menu" aria-controls="ccm-menu"><span class="ccm-burger" aria-hidden="true"></span>Menú</button>';
	$html .= '<nav class="ccm-menu-wrap" aria-label="Principal"><ul id="ccm-menu" class="ccm-menu" popover>';
	$html .= '<li>' . $link( '/', 'Inicio' ) . '</li>';
	$html .= '<li class="has-sub">' . $link( '/#servicios', 'Servicios <span class="ccm-caret" aria-hidden="true">▾</span>' ) . '<ul class="ccm-sub">' . $sub . '</ul></li>';
	$html .= '<li>' . $link( '/quienes-somos/', 'Quiénes Somos' ) . '</li>';
	$html .= '<li>' . $link( '/blog/', 'Blog' ) . '</li>';
	$html .= '<li>' . $link( '/contacto/', 'Contacto' ) . '</li>';
	$html .= '<li class="ccm-menu__close"><button type="button" popovertarget="ccm-menu" popovertargetaction="hide">Cerrar menú</button></li>';
	$html .= '</ul></nav>';
	$html .= '<a class="ccm-call" href="' . esc_attr( ccm_tel_href() ) . '"><span class="ccm-call__txt">Llamar </span>' . esc_html( CCM_PHONE ) . '</a>';
	return $html . '</div></div>';
}

add_action(
	'init',
	function () {
		wp_register_script(
			'ccm-blocks-editor',
			get_theme_file_uri( 'assets/js/blocks-editor.js' ),
			array( 'wp-blocks', 'wp-element', 'wp-server-side-render' ),
			CCM_VERSION,
			true
		);
		$blocks = array(
			'ccm/page-h1'     => array( 'Encabezado H1 (Banda Superior)', 'ccm_render_page_h1' ),
			'ccm/header-nav'  => array( 'Navegación Cerrajeros Chueca', 'ccm_render_header_nav' ),
			'ccm/breadcrumbs' => array( 'Migas de pan', 'ccm_render_breadcrumbs' ),
		);
		foreach ( $blocks as $name => $b ) {
			register_block_type(
				$name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'editor_script'   => 'ccm-blocks-editor',
					'render_callback' => $b[1],
					'supports'        => array(
						'html'     => false,
						'multiple' => false,
					),
				)
			);
		}
		add_shortcode( 'ccm_page_h1', 'ccm_render_page_h1' );
		add_shortcode( 'ccm_breadcrumbs', 'ccm_render_breadcrumbs' );
	}
);
