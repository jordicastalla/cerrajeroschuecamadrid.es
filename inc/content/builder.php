<?php
/**
 * Generador de marcado de bloques para las páginas de servicio, Quiénes Somos y Contacto.
 * Lo usan los patrones de /patterns; el resultado es marcado de bloques editable.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

function ccm_b_p( $text, $class = '' ) {
	$attr = $class ? ' {"className":"' . esc_attr( $class ) . '"}' : '';
	$cls  = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return "<!-- wp:paragraph{$attr} -->\n<p{$cls}>" . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
}

function ccm_b_h( $text, $level = 2 ) {
	$attr = 2 === $level ? '' : ' {"level":' . (int) $level . '}';
	return "<!-- wp:heading{$attr} -->\n<h{$level} class=\"wp-block-heading\">" . esc_html( $text ) . "</h{$level}>\n<!-- /wp:heading -->\n\n";
}

function ccm_b_list( $items, $ordered = false, $class = '' ) {
	$attrs = array();
	if ( $ordered ) {
		$attrs['ordered'] = true;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$json = $attrs ? ' ' . wp_json_encode( $attrs ) : '';
	$tag  = $ordered ? 'ol' : 'ul';
	$out  = "<!-- wp:list{$json} -->\n<{$tag} class=\"wp-block-list" . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	$li   = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
	}
	return $out . implode( "\n\n", $li ) . "</{$tag}>\n<!-- /wp:list -->\n\n";
}

function ccm_b_call( $label = 'Llamar al 919 930 817' ) {
	return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"is-style-ccm-call\"} -->\n<div class=\"wp-block-button is-style-ccm-call\"><a class=\"wp-block-button__link wp-element-button\" href=\"tel:+34919930817\">" . esc_html( $label ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n\n";
}

function ccm_b_img( $name, $hero = false ) {
	$img   = ccm_images()[ $name ];
	$class = $hero ? 'ccm-hero-img' : 'ccm-figure';
	return "<!-- wp:image {\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"{$class}\"} -->\n<figure class=\"wp-block-image size-full {$class}\"><img src=\"" . esc_url( ccm_img_url( $name ) ) . '" alt="' . esc_attr( $img[2] ) . "\"/></figure>\n<!-- /wp:image -->";
}

/** Sección <section class="ccm-section ..."> con contenido. */
function ccm_b_section( $inner, $class = '' ) {
	$cls = trim( 'ccm-section ' . $class );
	return "<!-- wp:group {\"tagName\":\"section\",\"align\":\"full\",\"className\":\"{$cls}\"} -->\n<section class=\"wp-block-group alignfull {$cls}\">" . $inner . "</section>\n<!-- /wp:group -->\n\n";
}

/** Hero split 55/45 de páginas interiores. */
function ccm_b_hero( $eyebrow, $h2, $lead, $img, $garantias = array() ) {
	$text  = ccm_b_p( esc_html( $eyebrow ), 'eyebrow' ) . ccm_b_h( $h2 ) . ccm_b_p( $lead, 'ccm-lead' ) . ccm_b_call();
	$text .= $garantias ? ccm_b_list( array_map( 'esc_html', $garantias ), false, 'ccm-garantias' ) : '';
	return "<!-- wp:group {\"tagName\":\"section\",\"align\":\"full\",\"className\":\"ccm-hero ccm-hero--inner\"} -->\n<section class=\"wp-block-group alignfull ccm-hero ccm-hero--inner\"><!-- wp:group {\"className\":\"ccm-hero__text\"} -->\n<div class=\"wp-block-group ccm-hero__text\">" . $text . "</div>\n<!-- /wp:group -->\n\n" . ccm_b_img( $img, true ) . "</section>\n<!-- /wp:group -->\n\n";
}

function ccm_b_faq( $title, $faqs ) {
	$inner = ccm_b_p( 'Preguntas frecuentes', 'eyebrow' ) . ccm_b_h( $title );
	foreach ( $faqs as $f ) {
		$inner .= "<!-- wp:details {\"className\":\"ccm-faq\"} -->\n<details class=\"wp-block-details ccm-faq\"><summary>" . esc_html( $f[0] ) . "</summary><!-- wp:paragraph -->\n<p>" . esc_html( $f[1] ) . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
	}
	return ccm_b_section( $inner, 'ccm-faq-section' );
}

/** Enlaces a los otros servicios (enlazado interno). */
function ccm_b_related( $current ) {
	$links = array();
	foreach ( ccm_services() as $slug => $s ) {
		if ( $slug !== $current ) {
			$links[] = '<a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $s[0] ) . ' en Chueca</a>';
		}
	}
	$inner = ccm_b_p( 'Otros servicios en el barrio', 'eyebrow' ) . ccm_b_list( $links, false, 'ccm-related' );
	return ccm_b_section( $inner, 'ccm-related-section' );
}

/**
 * Página de servicio completa.
 *
 * @param array $a Contenido: slug, img, eyebrow, h2, lead, garantias, blocks (secciones [h2, html]), faq_title, faqs.
 */
function ccm_service_page( $a ) {
	$out = ccm_b_hero( $a['eyebrow'], $a['h2'], $a['lead'], $a['img'], $a['garantias'] );
	foreach ( $a['blocks'] as $section ) {
		$out .= ccm_b_section( ccm_b_h( $section[0] ) . $section[1] );
	}
	$out .= ccm_b_faq( $a['faq_title'], $a['faqs'] );
	$out .= ccm_b_related( $a['slug'] );
	return $out;
}
