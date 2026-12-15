<?php
/**
 * Datos de negocio (NAP) y datos por página: fuente única de verdad del tema.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

const CCM_NAME      = 'Cerrajeros Chueca Madrid';
const CCM_PHONE     = '919 930 817';
const CCM_PHONE_E164 = '+34919930817';
const CCM_POSTCODE  = '28004';

/** Slugs de páginas legales provisionales: noindex, follow y fuera del sitemap. */
const CCM_LEGAL_SLUGS = array( 'aviso-legal', 'politica-de-privacidad', 'politica-de-cookies' );

/**
 * Ilustraciones del tema: nombre => [ancho, alto, alt].
 */
function ccm_images() {
	return array(
		'hero-oso-cerrajero-chueca'     => array( 1200, 1200, 'El Oso Maestro Cerrajero con chaleco azul petróleo, cinturón de herramientas y llavero de colores, sosteniendo un bombín y una llave en una calle de Chueca con balcones de hierro forjado' ),
		'servicio-apertura-puertas'     => array( 1200, 900, 'El Oso Cerrajero abriendo la puerta de madera de una vivienda en el portal de una finca mientras un vecino espera con la bolsa de la compra' ),
		'servicio-cambio-cerradura'     => array( 1200, 900, 'El Oso Cerrajero ajustando con un destornillador el bombín de latón y el escudo de una puerta de madera de una finca de Chueca' ),
		'servicio-cerrojos-antibumping' => array( 1200, 900, 'Primer plano del Oso Cerrajero probando la llave de un cerrojo de seguridad FAC montado en una puerta de madera' ),
		'servicio-cierres-metalicos'    => array( 1200, 900, 'El Oso Cerrajero reparando el candado de la persiana metálica de una galería de arte en una calle de Chueca' ),
		'quienes-somos-chueca'          => array( 1200, 900, 'El Oso Cerrajero con mandil verde midiendo un bombín con un calibre en su taller, rodeado de herramientas y llaves' ),
		'contacto-urgencias-chueca'     => array( 1200, 900, 'El Oso Cerrajero camina de noche por una calle empedrada de Chueca con su caja de herramientas coral y el llavero en la mano' ),
		'urgencias-coche-chueca'        => array( 1200, 900, 'El Oso Cerrajero conduce un coche azul con luz de aviso por una calle de Chueca de camino a una urgencia' ),
		'error-404-oso-puerta'          => array( 1200, 900, 'El Oso Cerrajero se rasca la cabeza mientras prueba una llave en la cerradura de una puerta de madera' ),
	);
}

/** URL de una ilustración del tema. */
function ccm_img_url( $name, $small = false ) {
	return get_theme_file_uri( 'assets/img/' . $name . ( $small ? '-600' : '' ) . '.webp' );
}

/**
 * Datos por página (slug). Title/Description de la tabla CTR del proyecto,
 * H1 por defecto e imagen principal (para og:image / ImageObject).
 */
function ccm_pages() {
	return array(
		'inicio'                      => array(
			'title'   => 'Inicio',
			'h1'      => 'Cerrajeros en Chueca Madrid 24 horas',
			'seo'     => 'Cerrajeros Chueca Madrid 24h · Urgencias · 919 930 817',
			'desc'    => 'Cerrajeros en Chueca disponibles 24 horas. Llegamos en 15 minutos a cualquier calle del 28004 para aperturas sin daños: 919 930 817.',
			'img'     => 'hero-oso-cerrajero-chueca',
			'pattern' => array( 'home-hero', 'home-servicios', 'home-mapa', 'home-diagnostico', 'home-faq', 'home-urgencias' ),
		),
		'apertura-puertas-chueca'     => array(
			'title'   => 'Apertura de Puertas en Chueca',
			'h1'      => 'Apertura de Puertas en Chueca 24 horas',
			'seo'     => 'Apertura de Puertas en Chueca 24h · 919 930 817',
			'desc'    => '¿Te has dejado las llaves dentro? Apertura urgente de puertas en Chueca sin dañar la madera ni la cerradura: 919 930 817.',
			'img'     => 'servicio-apertura-puertas',
			'pattern' => array( 'servicio-apertura', 'cta-urgencia' ),
			'service' => 'Apertura de puertas sin daños 24h',
		),
		'cambio-cerradura-chueca'     => array(
			'title'   => 'Cambio de Cerraduras en Chueca',
			'h1'      => 'Cambio de Cerraduras en Chueca',
			'seo'     => 'Cambio de Cerraduras en Chueca · 919 930 817',
			'desc'    => 'Sustitución de cerraduras y bombines en pisos de alquiler, portales antiguos y locales de Chueca (28004). Atención 24h: 919 930 817.',
			'img'     => 'servicio-cambio-cerradura',
			'pattern' => array( 'servicio-cambio', 'cta-urgencia' ),
			'service' => 'Cambio de cerraduras y bombines',
		),
		'cerrojos-antibumping-chueca' => array(
			'title'   => 'Cerrojos Antibumping en Chueca',
			'h1'      => 'Instalación de Cerrojos Antibumping en Chueca',
			'seo'     => 'Cerrojos Antibumping en Chueca · 919 930 817',
			'desc'    => 'Refuerza la puerta de tu vivienda en Chueca con cerrojos antibumping FAC y Lince de alta seguridad. Instalación limpia: 919 930 817.',
			'img'     => 'servicio-cerrojos-antibumping',
			'pattern' => array( 'servicio-cerrojos', 'cta-urgencia' ),
			'service' => 'Instalación de cerrojos antibumping',
		),
		'cierres-metalicos-chueca'    => array(
			'title'   => 'Cierres Metálicos en Chueca',
			'h1'      => 'Reparación y Apertura de Cierres Metálicos en Chueca',
			'seo'     => 'Cierres Metálicos en Chueca 24h · 919 930 817',
			'desc'    => 'Apertura y reparación de cierres metálicos y persianas de comercio en Barquillo, San Antón y Chueca. Urgencias 24h: 919 930 817.',
			'img'     => 'servicio-cierres-metalicos',
			'pattern' => array( 'servicio-cierres', 'cta-urgencia' ),
			'service' => 'Reparación y apertura de cierres metálicos',
		),
		'quienes-somos'               => array(
			'title'   => 'Quiénes Somos',
			'h1'      => 'Quiénes somos: maestros cerrajeros en Chueca',
			'seo'     => 'Quiénes Somos · Cerrajeros Chueca Madrid · 919 930 817',
			'desc'    => 'Conoce a nuestro equipo de maestros cerrajeros en Chueca y Centro. Trato cercano, oficio artesanal y respuesta rápida 24h: 919 930 817.',
			'img'     => 'quienes-somos-chueca',
			'pattern' => array( 'quienes-somos', 'cta-urgencia' ),
		),
		'blog'                        => array(
			'title'   => 'Blog',
			'h1'      => 'Blog de seguridad y cerrajería en Chueca',
			'seo'     => 'Blog de Seguridad y Cerrajería · Chueca Madrid',
			'desc'    => 'Consejos prácticos sobre puertas antiguas de Justicia, cerrojos antibumping y seguridad comercial en Chueca (28004).',
			'img'     => 'hero-oso-cerrajero-chueca',
			'pattern' => array(),
		),
		'contacto'                    => array(
			'title'   => 'Contacto',
			'h1'      => 'Contacto: cerrajeros urgentes 24h en Chueca',
			'seo'     => 'Contacto Cerrajeros Chueca 24 Horas · 919 930 817',
			'desc'    => 'Contacta con Cerrajeros Chueca Madrid las 24 horas, festivos incluidos. Llegada rápida en todo el barrio: 919 930 817.',
			'img'     => 'contacto-urgencias-chueca',
			'pattern' => array( 'contacto' ),
		),
	);
}

/** Datos de la página actual (o del objeto indicado) según su slug. */
function ccm_page_data( $post = null ) {
	$pages = ccm_pages();
	if ( null === $post ) {
		if ( is_front_page() ) {
			return $pages['inicio'];
		}
		if ( is_home() ) {
			return $pages['blog'];
		}
		if ( ! is_singular() ) {
			return null;
		}
		$post = get_queried_object();
	}
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	if ( (int) get_option( 'page_on_front' ) === $post->ID ) {
		return $pages['inicio'];
	}
	if ( (int) get_option( 'page_for_posts' ) === $post->ID ) {
		return $pages['blog'];
	}
	return $pages[ $post->post_name ] ?? null;
}

/** Los 4 servicios (slug => nombre corto, imagen, color de acento). */
function ccm_services() {
	return array(
		'apertura-puertas-chueca'     => array( 'Apertura de Puertas', 'servicio-apertura-puertas', 'coral' ),
		'cambio-cerradura-chueca'     => array( 'Cambio de Cerraduras', 'servicio-cambio-cerradura', 'ochre' ),
		'cerrojos-antibumping-chueca' => array( 'Cerrojos Antibumping', 'servicio-cerrojos-antibumping', 'sage' ),
		'cierres-metalicos-chueca'    => array( 'Cierres Metálicos', 'servicio-cierres-metalicos', 'plum' ),
	);
}

/** Enlace tel: único. */
function ccm_tel_href() {
	return 'tel:' . CCM_PHONE_E164;
}

/**
 * Logotipo: llavero de latón con las 5 llaves esmaltadas «CHUECA».
 *
 * @param int  $size Tamaño mostrado en px.
 * @param bool $lazy Carga diferida (footer).
 */
function ccm_logo_img( $size = 56, $lazy = false ) {
	$src = $size > 56 ? 192 : 112;
	return '<img class="ccm-logo-img" src="' . esc_url( get_theme_file_uri( 'assets/img/logo-llavero-chueca-' . $src . '.webp' ) ) . '" width="' . (int) $size . '" height="' . (int) $size . '" alt="" decoding="async"' . ( $lazy ? ' loading="lazy"' : '' ) . '>';
}
