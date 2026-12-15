<?php
/**
 * Title: Servicio · Cerrojos antibumping en Chueca
 * Slug: ccm/servicio-cerrojos
 * Categories: ccm
 * Inserter: yes
 */
echo ccm_service_page( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		'slug'      => 'cerrojos-antibumping-chueca',
		'img'       => 'servicio-cerrojos-antibumping',
		'eyebrow'   => 'Alta seguridad · Chueca 28004',
		'h2'        => 'Cerrojos antibumping FAC y Lince para puertas de Chueca',
		'lead'      => 'Un cerrojo suplementario de alta seguridad es la forma más eficaz de reforzar una puerta antigua sin sustituirla. Lo instalamos por el interior, sin alterar la fachada ni el portal. Pide valoración en el <a href="tel:+34919930817">919 930 817</a>.',
		'garantias' => array( 'Antibumping y antiextracción', 'Instalación limpia en madera maciza', 'Sin alterar la estética del portal' ),
		'blocks'    => array(
			array(
				'Por qué un cerrojo suplementario en una puerta antigua',
				ccm_b_p( 'Las puertas de madera maciza de las fincas de Justicia son robustas, pero suelen tener un único punto de cierre con una cerradura antigua. Un cerrojo suplementario añade un segundo punto de anclaje independiente, con su propio cilindro de seguridad, que dificulta tanto la apertura por manipulación como el forzado por palanca.' ) .
				ccm_b_p( 'Como se monta por la cara interior de la puerta, por fuera solo se ve un escudo discreto. Es una solución especialmente adecuada para fincas protegidas y portales donde no se quiere modificar la carpintería original.' ),
			),
			array(
				'Cerrojos de alta seguridad FAC y Lince',
				ccm_b_p( 'Trabajamos con cerrojos suplementarios de marcas españolas como FAC y Lince, con cilindros que incorporan protección antibumping, antiganzúa y antiextracción. Elegimos el modelo según el grosor de la hoja, el tipo de marco y el uso de la vivienda, y lo combinamos si hace falta con un escudo protector exterior.' ),
			),
			array(
				'Instalación sin dañar la madera',
				ccm_b_list(
					array(
						'<strong>Medición:</strong> comprobamos el grosor de la hoja, el estado del marco y la posición de la cerradura existente.',
						'<strong>Plantilla:</strong> marcamos los taladros para que el cerrojo quede alineado y no debilite la madera.',
						'<strong>Montaje:</strong> fijamos el cuerpo del cerrojo y su cerradero con tornillería adecuada a madera maciza.',
						'<strong>Ajuste:</strong> comprobamos que el pestillo entra sin forzar y entregamos las llaves.',
					),
					true,
					'ccm-steps'
				),
			),
			array(
				'Dónde lo instalamos en Chueca',
				ccm_b_p( 'Instalamos cerrojos antibumping en viviendas de las calles de Hortaleza, Fuencarral, Gravina y Libertad, en áticos del entorno de la Plaza de Chueca y en pisos de alquiler cuyos propietarios quieren reforzar la seguridad entre inquilinos. También en puertas de trastero y de locales.' ),
			),
		),
		'faq_title' => 'Preguntas frecuentes sobre cerrojos antibumping en Chueca',
		'faqs'      => array(
			array( '¿Qué es el bumping?', 'Es una técnica de apertura que utiliza una llave manipulada y pequeños golpes para mover los pernos del cilindro. Los cilindros antibumping están diseñados para resistirla.' ),
			array( '¿Se puede instalar un cerrojo en una puerta de madera antigua?', 'Sí, siempre que la hoja tenga grosor y estado suficientes. Lo valoramos in situ antes de proponerte un modelo.' ),
			array( '¿El cerrojo se ve desde la escalera?', 'Desde fuera solo queda a la vista el escudo del cilindro, que puede elegirse en un acabado discreto. El cuerpo del cerrojo va por el interior.' ),
		),
	)
);
