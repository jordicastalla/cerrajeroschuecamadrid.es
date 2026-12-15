<?php
/**
 * Title: Contacto
 * Slug: ccm/contacto
 * Categories: ccm
 * Inserter: yes
 */
echo ccm_b_hero( // phpcs:ignore WordPress.Security.EscapeOutput
	'Asistencia urgente 24h · Chueca 28004',
	'Llámanos: un cerrajero del barrio te atiende ahora',
	'Para cualquier urgencia de cerrajería en Chueca, la vía más rápida es el teléfono. Atendemos las 24 horas, todos los días del año, festivos incluidos.',
	'contacto-urgencias-chueca',
	array()
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ccm-section ccm-contact-nap"} -->
<section class="wp-block-group alignfull ccm-section ccm-contact-nap"><!-- wp:heading -->
<h2 class="wp-block-heading">Datos de contacto de Cerrajeros Chueca Madrid</h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"ccm/nap-contacto"} /--></section>
<!-- /wp:group -->

<?php
echo ccm_b_section( // phpcs:ignore WordPress.Security.EscapeOutput
	ccm_b_h( 'Zona de cobertura en Chueca (28004)' ) .
	ccm_b_p( 'Atendemos todo el ámbito de Chueca, en el barrio de Justicia del distrito Centro: entre la calle de Fernando VI, la Gran Vía, la calle del Barquillo y las calles de Hortaleza y Fuencarral.' ) .
	ccm_b_list(
		array(
			'Plaza de Chueca, Plaza de Pedro Zerolo y calle de San Marcos.',
			'Calles de Hortaleza, Fuencarral, Gravina y Libertad.',
			'Calle del Barquillo, Fernando VI y Augusto Figueroa.',
			'Mercado de San Antón, Plaza del Rey e Infantas.',
		)
	)
);
echo ccm_b_section( // phpcs:ignore WordPress.Security.EscapeOutput
	ccm_b_h( 'Qué decirnos al llamar para llegar antes' ) .
	ccm_b_list(
		array(
			'La calle y el número, y si es portal, piso o local.',
			'Qué ha pasado: puerta cerrada de golpe, llave echada, llave partida, persiana bloqueada…',
			'El tipo de puerta: madera antigua, blindada, de aluminio o cierre metálico.',
			'Un teléfono de contacto por si necesitamos confirmar algo de camino.',
		),
		true,
		'ccm-steps'
	)
);
