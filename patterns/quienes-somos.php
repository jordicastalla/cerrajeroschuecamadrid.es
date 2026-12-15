<?php
/**
 * Title: Quiénes Somos
 * Slug: ccm/quienes-somos
 * Categories: ccm
 * Inserter: yes
 */
echo ccm_b_hero( // phpcs:ignore WordPress.Security.EscapeOutput
	'Equipo local · Chueca y Centro',
	'Cerrajeros de oficio en Chueca, con trato directo',
	'Somos un equipo de maestros cerrajeros que trabaja en Chueca y en el centro de Madrid. Cuando llamas al <a href="tel:+34919930817">919 930 817</a> no hablas con una centralita: hablas con quien va a ir a tu puerta.',
	'quienes-somos-chueca',
	array( 'Atención directa sin intermediarios', 'Oficio artesanal', 'Respuesta rápida 24h' )
);
echo ccm_b_section( // phpcs:ignore WordPress.Security.EscapeOutput
	ccm_b_h( 'Oficio artesanal en el centro de Madrid' ) .
	ccm_b_p( 'La cerrajería es un oficio de manos y de paciencia. En un barrio con tantas fincas antiguas como Chueca, cada puerta es distinta: cerraduras embutidas de otra época, marcos que han trabajado con los años, portales con herrajes que merece la pena conservar. Nuestro trabajo consiste en resolver el problema respetando lo que ya funciona.' ) .
	ccm_b_p( 'Por eso preferimos abrir sin romper, ajustar antes que sustituir y, cuando hay que cambiar una pieza, buscar la que encaja en el hueco original.' )
);
echo ccm_b_section( // phpcs:ignore WordPress.Security.EscapeOutput
	ccm_b_h( 'Atención directa, sin intermediarios' ) .
	ccm_b_p( 'No somos un directorio ni una plataforma que reparte avisos. El teléfono que ves en esta web es el nuestro, y la persona que te atiende conoce el barrio y el trabajo. Eso nos permite darte una estimación realista de llegada y prepararnos para tu tipo de puerta antes de salir.' )
);
echo ccm_b_section( // phpcs:ignore WordPress.Security.EscapeOutput
	ccm_b_h( 'Cómo entendemos el trabajo en Chueca' ) .
	ccm_b_list(
		array(
			'<strong>Claridad:</strong> te explicamos qué vamos a hacer antes de empezar.',
			'<strong>Cuidado:</strong> técnicas no destructivas siempre que la cerradura lo permite.',
			'<strong>Disponibilidad:</strong> urgencias 24 horas, festivos incluidos.',
			'<strong>Barrio:</strong> viviendas, portales, comercios y locales de todo el 28004.',
		)
	)
);
