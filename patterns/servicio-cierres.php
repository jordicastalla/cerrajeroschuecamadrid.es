<?php
/**
 * Title: Servicio · Cierres metálicos en Chueca
 * Slug: ccm/servicio-cierres
 * Categories: ccm
 * Inserter: yes
 */
echo ccm_service_page( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		'slug'      => 'cierres-metalicos-chueca',
		'img'       => 'servicio-cierres-metalicos',
		'eyebrow'   => 'Comercios y locales · Chueca 28004',
		'h2'        => 'Apertura y reparación de cierres metálicos en Chueca, también de noche',
		'lead'      => 'La persiana del local no sube por la mañana o no baja a la hora del cierre. Atendemos comercios, galerías de arte, restaurantes y locales de ocio de todo el barrio las 24 horas. Llama al <a href="tel:+34919930817">919 930 817</a>.',
		'garantias' => array( 'Persianas enrollables de comercio', 'Candados de suelo y cerraduras centrales', 'Urgencias al cierre nocturno' ),
		'blocks'    => array(
			array(
				'Averías habituales en cierres metálicos',
				ccm_b_list(
					array(
						'La persiana se queda atascada a media altura o se desplaza torcida.',
						'Los muelles del eje han perdido tensión y la persiana pesa demasiado.',
						'Las guías laterales están golpeadas, sucias o deformadas.',
						'Lamas dobladas o desenganchadas tras un golpe.',
						'Candado de suelo o cerradura central forzados, oxidados o con la llave partida.',
					)
				),
			),
			array(
				'Galerías y comercios de Barquillo, Fernando VI y Augusto Figueroa',
				ccm_b_p( 'En el eje comercial del barrio predominan escaparates con persianas enrollables de lama ciega o microperforada. Además de abrir de urgencia, reparamos o sustituimos lamas, guías, ejes y muelles, y cambiamos candados y cerraduras centrales por modelos de mayor seguridad.' ),
			),
			array(
				'Restaurantes y ocio nocturno: San Antón, Plaza del Rey e Infantas',
				ccm_b_p( 'Cuando un cierre falla a la hora de cerrar, el local no puede quedarse abierto. Atendemos estas urgencias de madrugada para que la persiana quede bajada y asegurada esa misma noche, y volvemos para la reparación definitiva si hace falta una pieza.' ),
			),
			array(
				'Cómo trabajamos una urgencia de cierre metálico',
				ccm_b_list(
					array(
						'<strong>Llamada:</strong> nos dices si la persiana no sube, no baja o se ha quedado a medias.',
						'<strong>Seguridad:</strong> aseguramos la persiana para que no caiga de golpe.',
						'<strong>Apertura o cierre:</strong> liberamos candados o cerraduras y desbloqueamos la persiana.',
						'<strong>Reparación:</strong> ajustamos muelles, guías o lamas, o la dejamos asegurada hasta la reparación definitiva.',
					),
					true,
					'ccm-steps'
				),
			),
		),
		'faq_title' => 'Preguntas frecuentes sobre cierres metálicos en Chueca',
		'faqs'      => array(
			array( '¿Podéis venir de madrugada si la persiana no baja?', 'Sí. Atendemos urgencias de cierres metálicos las 24 horas para que el local no quede abierto.' ),
			array( '¿Qué hago si la persiana se ha quedado a media altura?', 'No la fuerces ni pases por debajo. Una persiana con los muelles vencidos puede caer de golpe. Llámanos y la aseguramos.' ),
			array( '¿Cada cuánto conviene revisar un cierre metálico?', 'Depende del uso, pero en persianas que se abren y cierran a diario conviene revisar guías, muelles y candados de forma periódica para evitar bloqueos.' ),
		),
	)
);
