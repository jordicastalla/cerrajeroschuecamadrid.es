<?php
/**
 * Title: Servicio · Cambio de cerraduras en Chueca
 * Slug: ccm/servicio-cambio
 * Categories: ccm
 * Inserter: yes
 */
echo ccm_service_page( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		'slug'      => 'cambio-cerradura-chueca',
		'img'       => 'servicio-cambio-cerradura',
		'eyebrow'   => 'Cerraduras y bombines · Chueca 28004',
		'h2'        => 'Cambio de cerraduras y bombines en Chueca, el mismo día',
		'lead'      => 'Acabas de entrar en un piso de alquiler, has perdido las llaves o han intentado forzar tu puerta. Sustituimos la cerradura o el bombín en el momento para que solo tú tengas llave. Llama al <a href="tel:+34919930817">919 930 817</a>.',
		'garantias' => array( 'Bombines europeos de seguridad', 'Cerraduras embutidas y de sobreponer', 'Viviendas, portales y locales' ),
		'blocks'    => array(
			array(
				'Cuándo conviene cambiar la cerradura',
				ccm_b_list(
					array(
						'Al entrar a vivir en un piso de alquiler: no sabes cuántas copias de la llave hay en circulación.',
						'Tras perder las llaves o sufrir un robo de bolso o mochila con documentación.',
						'Después de un intento de robo, aunque la puerta haya resistido.',
						'Cuando la llave cuesta de girar, se engancha o el bombín tiene holgura.',
						'Si tu bombín no tiene protección frente a bumping, ganzuado o extracción.',
					)
				),
			),
			array(
				'Bombín europeo o cerradura embutida: qué cambiamos en cada caso',
				ccm_b_p( 'En la mayoría de puertas blindadas de los pisos de Chueca basta con sustituir el bombín (el cilindro donde entra la llave). Es un trabajo rápido, limpio y que no obliga a tocar la puerta. Instalamos bombines de seguridad con protección antibumping, antiganzúa y antiextracción y, si lo prefieres, con llaves de copia controlada por tarjeta de propiedad.' ) .
				ccm_b_p( 'En las puertas de madera de las fincas antiguas es habitual encontrar cerraduras embutidas de modelos que ya no se fabrican. En ese caso buscamos una cerradura de seguridad compatible con el hueco existente para no tener que rebajar ni rellenar la madera.' ),
			),
			array(
				'Pisos de alquiler junto a Pedro Zerolo y la Plaza de Chueca',
				ccm_b_p( 'En las calles del eje central del barrio hay mucha rotación de inquilinos y de pisos de estancia corta. Cambiar el bombín al recibir las llaves es la forma más sencilla de asegurarte de que nadie más puede entrar. Si eres propietario, te recomendamos hacerlo entre un contrato y otro.' ) .
				ccm_b_p( 'Si vives de alquiler, lo prudente es acordarlo con la propiedad y guardar el bombín original para reinstalarlo al terminar el contrato, si así lo pactáis.' ),
			),
			array(
				'Cómo trabajamos un cambio de cerradura',
				ccm_b_list(
					array(
						'<strong>Valoración:</strong> identificamos el tipo de cerradura y las medidas del bombín.',
						'<strong>Propuesta:</strong> te explicamos las opciones de seguridad disponibles para tu puerta.',
						'<strong>Instalación:</strong> sustituimos la pieza sin dañar la puerta ni el marco.',
						'<strong>Prueba:</strong> comprobamos el funcionamiento con todas las llaves nuevas delante de ti.',
					),
					true,
					'ccm-steps'
				),
			),
		),
		'faq_title' => 'Preguntas frecuentes sobre cambio de cerraduras en Chueca',
		'faqs'      => array(
			array( '¿Cuánto se tarda en cambiar un bombín?', 'Un cambio de bombín estándar suele resolverse en poco tiempo una vez estamos en la puerta. Las cerraduras embutidas antiguas pueden requerir más trabajo de ajuste.' ),
			array( '¿Puedo cambiar la cerradura si vivo de alquiler?', 'Lo recomendable es comunicarlo a la propiedad y acordarlo. Una opción habitual es guardar el bombín original y volver a instalarlo al dejar la vivienda.' ),
			array( '¿Qué es un bombín antibumping?', 'Es un cilindro diseñado para resistir el bumping, una técnica de apertura que golpea una llave manipulada para mover los pernos. Los bombines de seguridad suelen añadir también protección antiganzúa y antiextracción.' ),
		),
	)
);
