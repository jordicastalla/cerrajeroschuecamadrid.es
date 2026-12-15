<?php
/**
 * Title: Home · Hero editorial 55/45
 * Slug: ccm/home-hero
 * Categories: ccm
 * Inserter: yes
 */
$ccm_img = ccm_images()['hero-oso-cerrajero-chueca'];
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ccm-hero"} -->
<section class="wp-block-group alignfull ccm-hero"><!-- wp:group {"className":"ccm-hero__text"} -->
<div class="wp-block-group ccm-hero__text"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Chueca · Justicia · Madrid 28004</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cerrajería urgente en Chueca: puertas abiertas a cualquier hora</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ccm-lead"} -->
<p class="ccm-lead">Somos cerrajeros de oficio que trabajan cada día entre Fernando VI y Gran Vía, entre Hortaleza y Barquillo. Conocemos las puertas de madera de las fincas antiguas, los bombines de los pisos de alquiler y las persianas de los comercios del barrio. Llámanos y te atiende directamente un cerrajero, de día o de madrugada.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ccm-call"} -->
<div class="wp-block-button is-style-ccm-call"><a class="wp-block-button__link wp-element-button" href="tel:+34919930817">Llamar al 919 930 817</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"ccm-garantias"} -->
<ul class="wp-block-list ccm-garantias"><!-- wp:list-item -->
<li>Llegada ~15 min en Centro</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Aperturas sin daños</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Fincas antiguas y comercios</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ccm-hero-img"} -->
<figure class="wp-block-image size-full ccm-hero-img"><img src="<?php echo esc_url( ccm_img_url( 'hero-oso-cerrajero-chueca' ) ); ?>" alt="<?php echo esc_attr( $ccm_img[2] ); ?>"/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
