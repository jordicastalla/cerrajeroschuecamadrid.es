<?php
/**
 * Title: Contenido de la página 404
 * Slug: ccm/contenido-404
 * Categories: ccm
 * Inserter: no
 */
$ccm_links = array();
foreach ( ccm_services() as $ccm_slug => $ccm_s ) {
	$ccm_links[] = '<a href="' . esc_url( home_url( '/' . $ccm_slug . '/' ) ) . '">' . esc_html( $ccm_s[0] ) . ' en Chueca</a>';
}
echo ccm_b_hero( // phpcs:ignore WordPress.Security.EscapeOutput
	'Error 404 · Esta puerta no existe',
	'Esta página no se abre, pero tu puerta sí',
	'La dirección que buscas no existe o ha cambiado. Si tienes una urgencia en Chueca, llámanos ahora y un cerrajero del barrio te atiende las 24 horas.',
	'hero-oso-cerrajero-chueca',
	array()
);
echo ccm_b_section( // phpcs:ignore WordPress.Security.EscapeOutput
	ccm_b_p( 'Accesos directos', 'eyebrow' ) .
	ccm_b_list( array_merge( $ccm_links, array( '<a href="' . esc_url( home_url( '/' ) ) . '">Volver al inicio</a>' ) ), false, 'ccm-related' )
);
