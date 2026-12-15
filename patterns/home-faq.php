<?php
/**
 * Title: Home · Preguntas frecuentes (acordeón nativo <details>)
 * Slug: ccm/home-faq
 * Categories: ccm
 * Description: Cada bloque Detalles se convierte automáticamente en una Question del Schema FAQPage.
 * Inserter: yes
 */
$ccm_faq = array(
	array( '¿Cuánto tardáis en llegar a una calle de Chueca?', 'Trabajamos en el centro de Madrid, así que en el 28004 solemos llegar en torno a 15 minutos. El tiempo real depende de la hora y del tráfico; al llamar te damos una estimación honesta.' ),
	array( '¿Podéis abrir la puerta sin romper la cerradura?', 'En la mayoría de aperturas por puerta cerrada de golpe usamos técnicas no destructivas que no dañan la madera ni la cerradura. Si la cerradura está averiada o con la llave echada, te explicamos las opciones antes de actuar.' ),
	array( '¿Trabajáis de noche, fines de semana y festivos?', 'Sí. Atendemos urgencias las 24 horas, todos los días del año, festivos incluidos, en el teléfono 919 930 817.' ),
	array( '¿Trabajáis en fincas antiguas con puertas de madera maciza?', 'Sí. Buena parte del barrio son fincas antiguas con puertas de madera maciza y portales protegidos. Abrimos y reforzamos estas puertas respetando la carpintería original.' ),
	array( '¿Reparáis cierres metálicos de comercios por la noche?', 'Sí. Atendemos persianas enrollables bloqueadas de comercios, galerías y locales de ocio de Barquillo, Augusto Figueroa, San Antón o Plaza del Rey, también a la hora del cierre.' ),
	array( '¿Qué cerrojo antibumping me recomendáis para una puerta antigua?', 'Depende del grosor de la hoja y del estado del marco. Trabajamos con cerrojos suplementarios de alta seguridad de marcas como FAC y Lince; valoramos la puerta in situ y te recomendamos el modelo adecuado.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ccm-section ccm-faq-section"} -->
<section class="wp-block-group alignfull ccm-section ccm-faq-section"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Preguntas frecuentes</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Preguntas frecuentes sobre cerrajeros en Chueca</h2>
<!-- /wp:heading -->
<?php foreach ( $ccm_faq as $ccm_f ) : ?>
<!-- wp:details {"className":"ccm-faq"} -->
<details class="wp-block-details ccm-faq"><summary><?php echo esc_html( $ccm_f[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $ccm_f[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?></section>
<!-- /wp:group -->
