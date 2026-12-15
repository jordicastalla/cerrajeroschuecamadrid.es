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
		'hero-oso-cerrajero-chueca'     => array( 1200, 1000, 'El Oso Maestro Cerrajero con chaleco azul petróleo y llavero de latón en una calle de Chueca con balcones de hierro forjado' ),
		'servicio-apertura-puertas'     => array( 1200, 800, 'El Oso Cerrajero abriendo sin daños una puerta de madera maciza de una finca madrileña con ganzúas finas' ),
		'servicio-cambio-cerradura'     => array( 1200, 800, 'El Oso Cerrajero instalando un bombín europeo de latón con escudo protector en una puerta de vivienda de Chueca' ),
		'servicio-cerrojos-antibumping' => array( 1200, 800, 'El Oso Cerrajero ajustando un cerrojo suplementario antibumping en el interior de una puerta residencial' ),
		'servicio-cierres-metalicos'    => array( 1200, 800, 'El Oso Cerrajero frente a una tienda de Chueca con la persiana metálica reparada y subida' ),
		'quienes-somos-chueca'          => array( 1200, 800, 'El Oso Cerrajero en su taller a pie de calle rodeado de llaves, calibres de latón y bocetos de cerraduras' ),
		'contacto-urgencias-chueca'     => array( 1200, 800, 'El Oso Cerrajero atendiendo una llamada urgente con su caja de herramientas coral' ),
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
			'pattern' => array( 'home-hero', 'home-servicios', 'home-mapa', 'home-diagnostico', 'home-faq', 'cta-urgencia' ),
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

/** SVG del logotipo (oso cerrajero / ojo de cerradura + llavero de 5 anillas). */
function ccm_logo_svg() {
	return '<svg class="ccm-logo-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" focusable="false"><rect width="40" height="40" rx="9" fill="#FAF8F5"/><circle cx="11.5" cy="10.5" r="4.6" fill="#1F4E5F"/><circle cx="28.5" cy="10.5" r="4.6" fill="#1F4E5F"/><circle cx="11.5" cy="10.5" r="2" fill="#D99B26"/><circle cx="28.5" cy="10.5" r="2" fill="#D99B26"/><circle cx="20" cy="18.5" r="10" fill="#1F4E5F"/><circle cx="20" cy="16.6" r="2.9" fill="#D99B26"/><path d="M18.5 18.2h3l1 6.3h-5z" fill="#D99B26"/><path d="M20 28.5v2.6" stroke="#1A1D20" stroke-width="1.2"/><g fill="none" stroke-width="1.5"><circle cx="12" cy="34" r="2.4" stroke="#D95D48"/><circle cx="16" cy="34" r="2.4" stroke="#D99B26"/><circle cx="20" cy="34" r="2.4" stroke="#5E8C6A"/><circle cx="24" cy="34" r="2.4" stroke="#1F4E5F"/><circle cx="28" cy="34" r="2.4" stroke="#6B4C6E"/></g></svg>';
}
