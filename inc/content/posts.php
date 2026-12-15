<?php
/**
 * Artículos iniciales del blog (marcado de bloques). Los usa el importador.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

$ccm_link = function ( $slug, $text ) {
	return '<a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $text ) . '</a>';
};

return array(
	array(
		'slug'    => 'reforzar-puertas-antiguas-fincas-chueca-justicia',
		'title'   => 'Fincas del siglo XIX en Chueca y Justicia: cómo reforzar puertas antiguas sin dañar la madera',
		'seo'     => 'Reforzar puertas antiguas en Chueca sin dañar la madera',
		'desc'    => 'Cómo mejorar la seguridad de una puerta de madera maciza en una finca antigua de Chueca o Justicia sin estropear la carpintería original.',
		'excerpt' => 'Las puertas de madera maciza de las fincas antiguas de Chueca son sólidas, pero su punto débil suele ser la cerradura. Así se refuerzan sin perder la carpintería original.',
		'content' =>
			ccm_b_p( 'Quien vive en una finca antigua de Chueca o del barrio de Justicia suele tener en casa una puerta de madera maciza que lleva más de un siglo en su sitio. Son puertas pesadas, nobles y con mucho carácter, pero casi siempre comparten un punto débil: una cerradura embutida de otra época, con un único punto de cierre y sin protección frente a las técnicas actuales de apertura.' ) .
			ccm_b_p( 'La buena noticia es que no hace falta cambiar la puerta para vivir tranquilo. Con las piezas adecuadas y un montaje cuidadoso se puede multiplicar su resistencia sin dañar la madera.' ) .
			ccm_b_h( 'Primero, un diagnóstico honesto de la puerta' ) .
			ccm_b_p( 'Antes de instalar nada conviene revisar tres cosas: el grosor y el estado de la hoja, el estado del marco y las bisagras, y el tipo de cerradura que tiene. Una hoja con grietas o un marco que se mueve no se arreglan con una cerradura mejor: primero hay que consolidar la carpintería.' ) .
			ccm_b_list(
				array(
					'<strong>Hoja:</strong> que no tenga grietas pasantes ni zonas blandas por humedad.',
					'<strong>Marco:</strong> que esté bien anclado al muro y no ceda al empujar la puerta cerrada.',
					'<strong>Bisagras o pernios:</strong> que no tengan holgura y que sus pasadores no se puedan extraer desde fuera.',
					'<strong>Cerradura:</strong> modelo, número de puntos de cierre y estado del cilindro o de la llave de gorja.',
				)
			) .
			ccm_b_h( 'El refuerzo más eficaz: un cerrojo suplementario' ) .
			ccm_b_p( 'En puertas antiguas, la mejora con mejor relación entre resultado e intervención suele ser un cerrojo suplementario de alta seguridad montado por la cara interior. Añade un segundo punto de anclaje independiente, con su propio cilindro antibumping y antiextracción, y por fuera solo deja a la vista un escudo discreto.' ) .
			ccm_b_p( 'Para que no debilite la madera es importante respetar las distancias a los cantos, taladrar con plantilla y usar tornillería adecuada a madera maciza. Te contamos cómo lo hacemos en nuestra página de ' . $ccm_link( 'cerrojos-antibumping-chueca', 'cerrojos antibumping en Chueca' ) . '.' ) .
			ccm_b_h( 'Otras mejoras que respetan la carpintería' ) .
			ccm_b_list(
				array(
					'<strong>Escudo protector:</strong> protege el cilindro frente a la extracción y el taladro sin tocar la estética general.',
					'<strong>Cerradero reforzado:</strong> una pletina metálica en el marco reparte el esfuerzo y evita que el pestillo arranque la madera al palanquear.',
					'<strong>Pernios antipalanca:</strong> en el lado de las bisagras impiden sacar la hoja aunque se corten o extraigan los pasadores.',
					'<strong>Ajuste de la hoja:</strong> una puerta que cierra sin rozar y con el resbalón bien alineado resiste mejor y desgasta menos la cerradura.',
				)
			) .
			ccm_b_h( 'Fincas protegidas y comunidades de vecinos' ) .
			ccm_b_p( 'El centro de Madrid tiene muchos edificios con algún grado de protección. Si la intervención afecta a la puerta de entrada de la vivienda por su cara interior, normalmente no cambia nada visible. Pero si quieres modificar el portal, la fachada o elementos comunes, consulta antes con tu comunidad y, si procede, con el Ayuntamiento.' ) .
			ccm_b_h( 'Lo que conviene evitar' ) .
			ccm_b_list(
				array(
					'Atornillar cerrojos de sobreponer genéricos con tornillos cortos: se arrancan con facilidad.',
					'Rebajar la madera en exceso para encajar una cerradura que no corresponde al hueco.',
					'Lubricar cilindros con aceites densos que acumulan polvo; mejor productos específicos en seco.',
				)
			) .
			ccm_b_p( 'Si tienes dudas sobre tu puerta, llámanos al <a href="tel:+34919930817">919 930 817</a>: la valoramos en el sitio y te proponemos la opción que mejor encaja con tu finca.' ),
	),
	array(
		'slug'    => 'cambiar-cerradura-piso-alquiler-28004',
		'title'   => 'Alquiler y cambio de piso en el 28004: por qué sustituir la cerradura el primer día',
		'seo'     => 'Cambiar la cerradura al entrar de alquiler en Chueca',
		'desc'    => 'Por qué conviene cambiar el bombín al entrar en un piso de alquiler en Chueca (28004), cómo acordarlo con la propiedad y qué bombín elegir.',
		'excerpt' => 'Cuando recibes las llaves de un piso de alquiler no sabes cuántas copias hay en circulación. Cambiar el bombín el primer día es sencillo y te da tranquilidad.',
		'content' =>
			ccm_b_p( 'En Chueca hay mucha vivienda de alquiler y mucha rotación: pisos que cambian de inquilino cada pocos años, apartamentos de estancias cortas y propietarios que gestionan las llaves a través de terceros. Cuando recibes las llaves de tu nuevo piso, en realidad no sabes cuántas copias existen ni quién las tiene.' ) .
			ccm_b_h( '¿Quién puede tener una copia de tu llave?' ) .
			ccm_b_list(
				array(
					'Inquilinos anteriores que hicieron copias para familiares o amigos.',
					'Personas que han trabajado en el piso: limpieza, reformas o mantenimiento.',
					'Agencias o gestores que han enseñado la vivienda.',
					'Cualquiera que haya tenido acceso a un llavero perdido y recuperado.',
				)
			) .
			ccm_b_p( 'No se trata de desconfiar de nadie en concreto, sino de que la seguridad de tu casa no dependa de llaves que no controlas.' ) .
			ccm_b_h( 'Cambiar el bombín: rápido y sin tocar la puerta' ) .
			ccm_b_p( 'En la mayoría de puertas blindadas basta con sustituir el bombín, el cilindro donde se introduce la llave. Es una operación limpia que no obliga a modificar la puerta. Aprovechar el cambio para instalar un bombín de seguridad con protección antibumping, antiganzúa y antiextracción mejora además la resistencia frente a las técnicas de apertura más comunes.' ) .
			ccm_b_p( 'Si quieres más control, existen bombines cuyas copias solo pueden hacerse presentando una tarjeta de propiedad. Te explicamos las opciones en nuestra página de ' . $ccm_link( 'cambio-cerradura-chueca', 'cambio de cerraduras en Chueca' ) . '.' ) .
			ccm_b_h( 'Acuérdalo con la propiedad' ) .
			ccm_b_p( 'Si vives de alquiler, lo recomendable es comunicar el cambio a la propiedad y acordarlo. Una fórmula habitual es guardar el bombín original y volver a montarlo al terminar el contrato. Dejarlo por escrito, aunque sea en un correo, evita malentendidos.' ) .
			ccm_b_p( 'Si eres propietario, cambiar el bombín entre un inquilino y el siguiente es una buena práctica que protege a quien entra y también a tu vivienda.' ) .
			ccm_b_h( 'Una lista rápida para el día de la mudanza' ) .
			ccm_b_list(
				array(
					'Comprueba que la puerta cierra sin forzar y que el resbalón entra bien.',
					'Cambia el bombín y guarda las llaves nuevas en un lugar controlado.',
					'Revisa también buzón, trastero y portal si dependen de llaves del piso.',
					'Si la puerta es de madera antigua, valora añadir un cerrojo suplementario.',
				),
				true
			) .
			ccm_b_p( '¿Acabas de mudarte a Chueca? Llámanos al <a href="tel:+34919930817">919 930 817</a> y lo dejamos resuelto el mismo día.' ),
	),
	array(
		'slug'    => 'mantenimiento-cierres-metalicos-comercios-chueca',
		'title'   => 'Persianas y cierres de comercio en Barquillo y Augusto Figueroa: mantenimiento ante bloqueos nocturnos',
		'seo'     => 'Mantenimiento de cierres metálicos de comercio en Chueca',
		'desc'    => 'Cómo evitar que la persiana metálica de tu comercio en Chueca se bloquee al cierre: guías, muelles, lamas, candados y qué hacer ante una avería.',
		'excerpt' => 'Una persiana metálica que falla a la hora de cerrar deja el local expuesto toda la noche. Unas revisiones sencillas evitan la mayoría de bloqueos.',
		'content' =>
			ccm_b_p( 'Las calles comerciales de Chueca, como Barquillo o Augusto Figueroa, viven de sus escaparates: galerías de arte, zapaterías, tiendas independientes, bares y restaurantes. Casi todos protegen la fachada con una persiana metálica enrollable que se sube y se baja a diario. Y cuando falla, suele hacerlo en el peor momento: a la hora del cierre.' ) .
			ccm_b_h( 'Cómo funciona una persiana enrollable de comercio' ) .
			ccm_b_p( 'La persiana está formada por lamas que se enrollan en un eje situado sobre el hueco. En las persianas manuales, unos muelles dentro del eje compensan el peso para que pueda subirse a mano; en las motorizadas, un motor hace ese trabajo. Las lamas se desplazan por dos guías laterales y la persiana se asegura abajo con candados de suelo o con una cerradura central.' ) .
			ccm_b_h( 'Las causas más frecuentes de bloqueo' ) .
			ccm_b_list(
				array(
					'<strong>Guías sucias o golpeadas:</strong> la suciedad, los restos de pintura o un golpe de un vehículo de reparto hacen que las lamas rocen y se atasquen.',
					'<strong>Muelles vencidos:</strong> con el tiempo pierden tensión y la persiana pesa cada vez más, hasta que no se puede subir.',
					'<strong>Lamas dobladas o desenganchadas:</strong> una lama deformada puede encajarse en la guía y bloquear todo el cierre.',
					'<strong>Candados y cerraduras:</strong> la humedad y la suciedad del suelo oxidan los candados; también son el objetivo habitual de quien intenta forzar el local.',
				)
			) .
			ccm_b_h( 'Mantenimiento sencillo que evita sustos' ) .
			ccm_b_list(
				array(
					'Limpia las guías periódicamente y retira restos que puedan hacer tope.',
					'Lubrica guías y mecanismos con productos que no acumulen polvo, como los de silicona en seco, en lugar de grasas densas.',
					'Fíjate en los ruidos nuevos o en si la persiana cuesta más de subir: suelen avisar de un problema en los muelles.',
					'Revisa los candados de suelo y sustitúyelos si la llave entra con dificultad o hay óxido.',
					'Programa una revisión profesional del eje, los muelles y los anclajes cada cierto tiempo, según el uso.',
				)
			) .
			ccm_b_h( 'Si la persiana se bloquea al cerrar' ) .
			ccm_b_p( 'No la fuerces ni la dejes a media altura sin asegurar: una persiana con los muelles dañados puede caer de golpe. Tampoco pases por debajo. Lo más seguro es llamar a un cerrajero que pueda bajarla y asegurarla esa misma noche, y programar después la reparación definitiva.' ) .
			ccm_b_p( 'Atendemos estas urgencias las 24 horas en todo el barrio. Puedes ver cómo trabajamos en ' . $ccm_link( 'cierres-metalicos-chueca', 'cierres metálicos en Chueca' ) . ' o llamarnos directamente al <a href="tel:+34919930817">919 930 817</a>.' ),
	),
);
