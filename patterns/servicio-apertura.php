<?php
/**
 * Title: Servicio · Apertura de puertas en Chueca
 * Slug: ccm/servicio-apertura
 * Categories: ccm
 * Inserter: yes
 */
echo ccm_service_page( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		'slug'      => 'apertura-puertas-chueca',
		'img'       => 'servicio-apertura-puertas',
		'eyebrow'   => 'Urgencias 24h · Chueca 28004',
		'h2'        => 'Abrimos tu puerta en Chueca sin dañar la madera ni la cerradura',
		'lead'      => 'Te has dejado las llaves dentro, la puerta se ha cerrado de golpe o la llave ya no gira. Llámanos al <a href="tel:+34919930817">919 930 817</a> y un cerrajero del barrio sale hacia tu portal, sea la hora que sea.',
		'garantias' => array( 'Técnicas no destructivas', 'Fincas antiguas y pisos de alquiler', 'Servicio 24h, festivos incluidos' ),
		'blocks'    => array(
			array(
				'Cuándo llamar a un cerrajero de apertura en Chueca',
				ccm_b_list(
					array(
						'La puerta se ha cerrado de golpe y las llaves se han quedado dentro.',
						'Has perdido las llaves o te las han robado y no puedes entrar en casa.',
						'La llave se ha partido dentro del bombín o ya no gira.',
						'La cerradura antigua de la puerta de madera se ha bloqueado.',
						'No puedes abrir el portal comunitario o el trastero.',
					)
				),
			),
			array(
				'Apertura sin daños en puertas de madera maciza del siglo XIX',
				ccm_b_p( 'En calles como Hortaleza, Fuencarral, Gravina o Libertad muchas viviendas conservan puertas de madera maciza con cerraduras embutidas antiguas. Son puertas que no admiten métodos agresivos: un palanqueo mal hecho astilla la hoja o el marco y la reparación sale cara.' ) .
				ccm_b_p( 'Por eso empezamos siempre por las técnicas no destructivas: apertura del resbalón con láminas finas cuando la puerta solo está cerrada de golpe, y ganzúas o herramientas de impresión cuando el mecanismo lo permite. Solo si la cerradura está averiada o con varias vueltas de llave te proponemos alternativas, y te las explicamos antes de tocar nada.' ),
			),
			array(
				'Pisos de alquiler, áticos y portales protegidos',
				ccm_b_p( 'Alrededor de la Plaza de Chueca, la Plaza de Pedro Zerolo y la calle San Marcos hay muchos pisos de alquiler con puertas blindadas y bombines de seguridad. En estos casos valoramos el modelo de bombín para elegir el método de apertura más limpio y, si hace falta, sustituimos el bombín en el momento para que te quedes con llaves nuevas.' ) .
				ccm_b_p( 'En portales protegidos y fincas catalogadas trabajamos con especial cuidado para no alterar herrajes ni carpinterías originales.' ),
			),
			array(
				'Cómo trabajamos en una apertura urgente',
				ccm_b_list(
					array(
						'<strong>Llamada:</strong> nos cuentas el tipo de puerta, si está cerrada de golpe o con llave y en qué calle estás.',
						'<strong>Desplazamiento:</strong> salimos hacia tu dirección en Chueca; en el centro solemos llegar en torno a 15 minutos.',
						'<strong>Diagnóstico:</strong> comprobamos la puerta y la cerradura y te explicamos qué vamos a hacer.',
						'<strong>Apertura:</strong> abrimos con la técnica menos invasiva posible.',
						'<strong>Comprobación:</strong> verificamos que la cerradura funciona y, si lo necesitas, cambiamos el bombín.',
					),
					true,
					'ccm-steps'
				),
			),
		),
		'faq_title' => 'Preguntas frecuentes sobre apertura de puertas en Chueca',
		'faqs'      => array(
			array( '¿Abrís puertas blindadas en Chueca?', 'Sí. Abrimos puertas blindadas y acorazadas de viviendas del barrio. El método depende de si la puerta está cerrada de golpe o con la llave echada y del tipo de bombín.' ),
			array( '¿Necesito demostrar que vivo en la vivienda?', 'Sí. Antes o después de la apertura te pediremos que acredites que tienes derecho a acceder a la vivienda, por ejemplo con tu documentación o un contrato a tu nombre.' ),
			array( '¿Qué hago si la llave se ha partido dentro de la cerradura?', 'No intentes sacarla con objetos que puedan empujarla más adentro. Llámanos: extraemos el fragmento y, si el bombín ha quedado dañado, lo sustituimos en el momento.' ),
		),
	)
);
