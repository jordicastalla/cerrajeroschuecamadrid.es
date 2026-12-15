<?php
/**
 * SEO: robots, sitemaps nativos y fallback de title/description/canonical/Open Graph/Twitter
 * cuando no hay Yoast SEO, Rank Math ni The SEO Framework activos.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

/** ¿Es una página legal provisional (noindex, follow)? */
function ccm_is_legal_page( $post = null ) {
	$post = get_post( $post ?? get_queried_object_id() );
	return $post && 'page' === $post->post_type && in_array( $post->post_name, CCM_LEGAL_SLUGS, true );
}

function ccm_should_noindex() {
	return is_search() || ( is_page() && ccm_is_legal_page() );
}

/* ---------- Robots (siempre, con o sin plugin) ---------- */

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( ccm_should_noindex() ) {
			unset( $robots['index'], $robots['max-image-preview'] );
			$robots['noindex'] = true;
			$robots['follow']  = true;
		} elseif ( ! ccm_seo_plugin_active() ) {
			$robots['max-image-preview'] = 'large';
		}
		return $robots;
	}
);

add_filter(
	'wpseo_robots',
	function ( $robots ) {
		return ccm_should_noindex() ? 'noindex, follow' : $robots;
	}
);

add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if ( ccm_should_noindex() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	}
);

/* ---------- Sitemaps nativos de WordPress ---------- */

add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

add_filter(
	'wp_sitemaps_taxonomies',
	function ( $taxonomies ) {
		unset( $taxonomies['post_tag'], $taxonomies['post_format'] );
		return $taxonomies;
	}
);

add_filter(
	'wp_sitemaps_taxonomies_query_args',
	function ( $args ) {
		$args['hide_empty'] = true;
		return $args;
	}
);

add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' !== $post_type ) {
			return $args;
		}
		$exclude = get_posts(
			array(
				'post_type'      => 'page',
				'post_name__in'  => CCM_LEGAL_SLUGS,
				'fields'         => 'ids',
				'posts_per_page' => 10,
				'post_status'    => 'any',
			)
		);
		if ( $exclude ) {
			$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $exclude );
		}
		return $args;
	},
	10,
	2
);

/* ---------- Fallback SEO (solo sin plugin SEO) ---------- */

/** ID de la página/entrada que representa la vista actual (front/blog/singular). */
function ccm_context_post_id() {
	if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
		return (int) get_option( 'page_on_front' );
	}
	if ( is_home() ) {
		return (int) get_option( 'page_for_posts' );
	}
	return is_singular() ? (int) get_queried_object_id() : 0;
}

function ccm_seo_title() {
	$id   = ccm_context_post_id();
	$meta = $id ? trim( (string) get_post_meta( $id, '_ccm_seo_title', true ) ) : '';
	if ( '' !== $meta ) {
		return $meta;
	}
	$data = ccm_page_data();
	if ( $data ) {
		return $data['seo'];
	}
	if ( is_singular() ) {
		return get_the_title() . ' · ' . CCM_NAME;
	}
	if ( is_404() ) {
		return 'Página no encontrada · ' . CCM_NAME . ' · ' . CCM_PHONE;
	}
	if ( is_search() ) {
		return 'Búsqueda: ' . get_search_query() . ' · ' . CCM_NAME;
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() ) . ' · ' . CCM_NAME;
	}
	return CCM_NAME;
}

function ccm_seo_description() {
	$id   = ccm_context_post_id();
	$meta = $id ? trim( (string) get_post_meta( $id, '_ccm_seo_desc', true ) ) : '';
	if ( '' !== $meta ) {
		return $meta;
	}
	$data = ccm_page_data();
	if ( $data ) {
		return $data['desc'];
	}
	if ( is_singular() ) {
		$post = get_post();
		$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		return wp_html_excerpt( preg_replace( '/\s+/', ' ', $text ), 152, '…' );
	}
	if ( is_archive() ) {
		$desc = wp_strip_all_tags( get_the_archive_description() );
		if ( $desc ) {
			return wp_html_excerpt( $desc, 152, '…' );
		}
	}
	return 'Cerrajeros urgentes 24h en Chueca (28004, Madrid Centro): aperturas sin daños, cambio de cerraduras y cierres metálicos. ' . CCM_PHONE . '.';
}

function ccm_canonical_url() {
	if ( is_404() || is_search() ) {
		return '';
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$url   = '';
	if ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$url  = $blog ? get_permalink( $blog ) : home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_queried_object_id() );
	} elseif ( is_date() ) {
		return '';
	}
	if ( ! $url || is_wp_error( $url ) ) {
		return '';
	}
	return $paged > 1 ? trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' ) : $url;
}

/** Imagen principal de la vista: destacada o ilustración del tema. [url, w, h, alt, type] */
function ccm_primary_image() {
	$id = ccm_context_post_id();
	if ( $id && has_post_thumbnail( $id ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'full' );
		if ( $img ) {
			$alt = (string) get_post_meta( get_post_thumbnail_id( $id ), '_wp_attachment_image_alt', true );
			return array( $img[0], (int) $img[1], (int) $img[2], $alt ? $alt : get_the_title( $id ), (string) get_post_mime_type( get_post_thumbnail_id( $id ) ) );
		}
	}
	$data   = ccm_page_data();
	$name   = $data['img'] ?? 'hero-oso-cerrajero-chueca';
	$images = ccm_images();
	return array( ccm_img_url( $name ), $images[ $name ][0], $images[ $name ][1], $images[ $name ][2], 'image/webp' );
}

if ( ! function_exists( 'ccm_boot_seo_fallback' ) ) {
	/** Engancha la salida SEO del tema solo si no hay plugin SEO. */
	function ccm_boot_seo_fallback() {
		if ( ccm_seo_plugin_active() ) {
			return;
		}
		add_filter( 'pre_get_document_title', 'ccm_seo_title', 20 );
		remove_action( 'wp_head', 'rel_canonical' );
		add_action( 'wp_head', 'ccm_print_seo_meta', 2 );
	}
}
add_action( 'wp', 'ccm_boot_seo_fallback' );

function ccm_print_seo_meta() {
	$title = ccm_seo_title();
	$desc  = ccm_seo_description();
	$canon = ccm_canonical_url();
	$img   = ccm_primary_image();
	$type  = is_singular( 'post' ) ? 'article' : 'website';
	$out   = array();

	$out[] = '<meta name="description" content="' . esc_attr( $desc ) . '">';
	if ( $canon ) {
		$out[] = '<link rel="canonical" href="' . esc_url( $canon ) . '">';
	}
	$og = array(
		'og:locale'       => 'es_ES',
		'og:type'         => $type,
		'og:title'        => $title,
		'og:description'  => $desc,
		'og:site_name'    => CCM_NAME,
		'og:image'        => $img[0],
		'og:image:width'  => $img[1],
		'og:image:height' => $img[2],
		'og:image:type'   => $img[4],
		'og:image:alt'    => $img[3],
	);
	$id = ccm_context_post_id();
	if ( $id ) {
		$og['article:modified_time'] = get_post_modified_time( 'c', true, $id );
		if ( 'article' === $type ) {
			$og['article:published_time'] = get_post_time( 'c', true, $id );
		}
	}
	if ( $canon ) {
		$og = array_slice( $og, 0, 4, true ) + array( 'og:url' => $canon ) + array_slice( $og, 4, null, true );
	}
	foreach ( $og as $prop => $val ) {
		$out[] = '<meta property="' . esc_attr( $prop ) . '" content="' . esc_attr( (string) $val ) . '">';
	}
	$tw = array(
		'twitter:card'        => 'summary_large_image',
		'twitter:title'       => $title,
		'twitter:description' => $desc,
		'twitter:image'       => $img[0],
		'twitter:image:alt'   => $img[3],
	);
	foreach ( $tw as $name => $val ) {
		$out[] = '<meta name="' . esc_attr( $name ) . '" content="' . esc_attr( (string) $val ) . '">';
	}
	echo implode( "\n", $out ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba.
}
