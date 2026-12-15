<?php
/**
 * JSON-LD @graph unificado: Locksmith, WebSite, WebPage, ImageObject, BreadcrumbList, FAQPage
 * (y BlogPosting en entradas). Sin precios. Con plugin SEO activo solo se añaden los nodos
 * de negocio (Locksmith) y FAQPage, que los plugins no generan, para no duplicar el schema base.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

/** Extrae preguntas/respuestas de los bloques core/details del contenido. */
function ccm_extract_faqs( $content ) {
	$faqs = array();
	$walk = function ( $blocks ) use ( &$walk, &$faqs ) {
		foreach ( $blocks as $block ) {
			if ( 'core/details' === $block['blockName'] ) {
				if ( preg_match( '#<summary[^>]*>(.*?)</summary>#s', $block['innerHTML'], $m ) ) {
					$answer = '';
					foreach ( $block['innerBlocks'] as $inner ) {
						$answer .= ' ' . render_block( $inner );
					}
					$q = trim( wp_strip_all_tags( $m[1] ) );
					$a = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $answer ) ) );
					if ( $q && $a ) {
						$faqs[] = array( $q, $a );
					}
				}
			}
			if ( ! empty( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};
	$walk( parse_blocks( (string) $content ) );
	return $faqs;
}

function ccm_locksmith_node() {
	$home   = home_url( '/' );
	$images = ccm_images();
	$offers = array();
	foreach ( ccm_pages() as $slug => $p ) {
		if ( empty( $p['service'] ) ) {
			continue;
		}
		$offers[] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type'      => 'Service',
				'name'       => $p['service'] . ' en Chueca',
				'url'        => home_url( '/' . $slug . '/' ),
				'areaServed' => array( '@id' => $home . '#area-chueca' ),
				'provider'   => array( '@id' => $home . '#locksmith' ),
			),
		);
	}
	return array(
		'@type'                     => 'Locksmith',
		'@id'                       => $home . '#locksmith',
		'name'                      => CCM_NAME,
		'url'                       => $home,
		'telephone'                 => CCM_PHONE_E164,
		'image'                     => array(
			'@type'  => 'ImageObject',
			'url'    => ccm_img_url( 'hero-oso-cerrajero-chueca' ),
			'width'  => $images['hero-oso-cerrajero-chueca'][0],
			'height' => $images['hero-oso-cerrajero-chueca'][1],
		),
		'logo'                      => array(
			'@type'  => 'ImageObject',
			'url'    => get_theme_file_uri( 'assets/img/logo-llavero-chueca-512.png' ),
			'width'  => 512,
			'height' => 512,
		),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Madrid',
			'postalCode'      => CCM_POSTCODE,
			'addressRegion'   => 'Comunidad de Madrid',
			'addressCountry'  => 'ES',
		),
		'openingHoursSpecification' => array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
			'opens'     => '00:00',
			'closes'    => '23:59',
		),
		'areaServed'                => array(
			array(
				'@type'   => 'Place',
				'@id'     => $home . '#area-chueca',
				'name'    => 'Chueca, Madrid',
				'address' => array(
					'@type'           => 'PostalAddress',
					'postalCode'      => CCM_POSTCODE,
					'addressLocality' => 'Madrid',
					'addressCountry'  => 'ES',
				),
			),
			array(
				'@type' => 'Place',
				'name'  => 'Barrio de Justicia, Madrid',
			),
			array(
				'@type' => 'AdministrativeArea',
				'name'  => 'Distrito Centro, Madrid',
			),
		),
		'hasOfferCatalog'           => array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Servicios de cerrajería en Chueca',
			'itemListElement' => $offers,
		),
	);
}

function ccm_build_graph() {
	$home  = home_url( '/' );
	$graph = array( ccm_locksmith_node() );
	$id    = ccm_context_post_id();
	$faqs  = $id ? ccm_extract_faqs( get_post_field( 'post_content', $id ) ) : array();
	$url   = ccm_canonical_url();
	$faq_q = array_map(
		function ( $f ) {
			return array(
				'@type'          => 'Question',
				'name'           => $f[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $f[1],
				),
			);
		},
		$faqs
	);

	if ( ccm_seo_plugin_active() ) {
		if ( $faq_q && $url ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'url'        => $url,
				'mainEntity' => $faq_q,
			);
		}
		return $graph;
	}

	$graph[] = array(
		'@type'      => 'WebSite',
		'@id'        => $home . '#website',
		'url'        => $home,
		'name'       => CCM_NAME,
		'inLanguage' => 'es-ES',
		'publisher'  => array( '@id' => $home . '#locksmith' ),
	);

	if ( ! $url ) {
		return $graph;
	}

	$img     = ccm_primary_image();
	$graph[] = array(
		'@type'      => 'ImageObject',
		'@id'        => $url . '#primaryimage',
		'url'        => $img[0],
		'contentUrl' => $img[0],
		'width'      => $img[1],
		'height'     => $img[2],
		'caption'    => $img[3],
		'inLanguage' => 'es-ES',
	);

	$type = 'WebPage';
	$slug = $id ? get_post_field( 'post_name', $id ) : '';
	if ( is_home() || is_archive() ) {
		$type = 'CollectionPage';
	} elseif ( 'contacto' === $slug ) {
		$type = 'ContactPage';
	} elseif ( 'quienes-somos' === $slug ) {
		$type = 'AboutPage';
	}
	$page = array(
		'@type'              => $faq_q ? array( $type, 'FAQPage' ) : $type,
		'@id'                => $url . '#webpage',
		'url'                => $url,
		'name'               => ccm_seo_title(),
		'description'        => ccm_seo_description(),
		'isPartOf'           => array( '@id' => $home . '#website' ),
		'about'              => array( '@id' => $home . '#locksmith' ),
		'primaryImageOfPage' => array( '@id' => $url . '#primaryimage' ),
		'inLanguage'         => 'es-ES',
	);
	if ( $id ) {
		$page['datePublished'] = get_post_time( 'c', true, $id );
		$page['dateModified']  = get_post_modified_time( 'c', true, $id );
	}
	if ( $faq_q ) {
		$page['mainEntity'] = $faq_q;
	}

	if ( ! is_front_page() ) {
		$items = array();
		foreach ( ccm_breadcrumb_trail() as $i => $crumb ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $crumb[0],
			);
			if ( $crumb[1] ) {
				$item['item'] = $crumb[1];
			}
			$items[] = $item;
		}
		$graph[]            = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => $items,
		);
		$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
	}
	$graph[] = $page;

	if ( is_singular( 'post' ) ) {
		$graph[] = array(
			'@type'            => 'BlogPosting',
			'@id'              => $url . '#article',
			'headline'         => wp_strip_all_tags( get_the_title( $id ) ),
			'datePublished'    => get_post_time( 'c', true, $id ),
			'dateModified'     => get_post_modified_time( 'c', true, $id ),
			'author'           => array( '@id' => $home . '#locksmith' ),
			'publisher'        => array( '@id' => $home . '#locksmith' ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'image'            => array( '@id' => $url . '#primaryimage' ),
			'inLanguage'       => 'es-ES',
		);
	}
	return $graph;
}

add_action(
	'wp_head',
	function () {
		if ( is_404() || is_search() || ( is_page() && ccm_is_legal_page() ) ) {
			return;
		}
		$json = array(
			'@context' => 'https://schema.org',
			'@graph'   => ccm_build_graph(),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	30
);
