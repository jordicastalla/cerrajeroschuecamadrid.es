<?php
/**
 * Title: Home · Grid de los 4 servicios en Chueca
 * Slug: ccm/home-servicios
 * Categories: ccm
 * Inserter: yes
 */
$ccm_cards = array(
	'apertura-puertas-chueca'     => array( 'Apertura de puertas en Chueca', 'Te has dejado las llaves dentro o la puerta se ha cerrado de golpe. Abrimos con técnicas no destructivas puertas de madera maciza, blindadas y de portal, sin astillar el marco.' ),
	'cambio-cerradura-chueca'     => array( 'Cambio de cerraduras en Chueca', 'Sustituimos bombines europeos y cerraduras embutidas el mismo día: ideal al entrar en un piso de alquiler, tras perder las llaves o después de un intento de robo.' ),
	'cerrojos-antibumping-chueca' => array( 'Cerrojos antibumping en Chueca', 'Instalamos cerrojos suplementarios de alta seguridad FAC y Lince, antibumping y antiextracción, que refuerzan las puertas antiguas sin alterar la estética del portal.' ),
	'cierres-metalicos-chueca'    => array( 'Cierres metálicos en Chueca', 'Abrimos y reparamos persianas enrollables de comercios, galerías y locales de ocio: ejes, muelles, guías, lamas, candados de suelo y cerraduras centrales.' ),
);
$ccm_imgs  = ccm_images();
$ccm_svc   = ccm_services();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ccm-section ccm-services","anchor":"servicios"} -->
<section id="servicios" class="wp-block-group alignfull ccm-section ccm-services"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Cuatro oficios, un mismo barrio</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Servicios de cerrajería en Chueca</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"ccm-cards"} -->
<div class="wp-block-group ccm-cards"><?php foreach ( $ccm_cards as $ccm_slug => $ccm_c ) : ?>
<!-- wp:group {"className":"ccm-card ccm-card--<?php echo esc_attr( $ccm_svc[ $ccm_slug ][2] ); ?>"} -->
<div class="wp-block-group ccm-card ccm-card--<?php echo esc_attr( $ccm_svc[ $ccm_slug ][2] ); ?>"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ccm-card__img"} -->
<figure class="wp-block-image size-full ccm-card__img"><img src="<?php echo esc_url( ccm_img_url( $ccm_svc[ $ccm_slug ][1] ) ); ?>" alt="<?php echo esc_attr( $ccm_imgs[ $ccm_svc[ $ccm_slug ][1] ][2] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/' . $ccm_slug . '/' ) ); ?>"><?php echo esc_html( $ccm_c[0] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $ccm_c[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
