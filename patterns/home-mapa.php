<?php
/**
 * Title: Home · Mapa SVG del perímetro de Chueca + 4 ejes del barrio
 * Slug: ccm/home-mapa
 * Categories: ccm
 * Inserter: yes
 */
$ccm_ejes = array(
	array( 'coral', 'Eje Central: Plaza de Chueca, Pedro Zerolo y San Marcos', 'Apartamentos reformados, áticos y pisos de alquiler con alta rotación de inquilinos. Aquí lo más habitual es la apertura urgente 24h y la sustitución inmediata de cerraduras y bombines al cambiar de inquilino.', array( 'apertura-puertas-chueca', 'Apertura urgente de puertas' ) ),
	array( 'ochre', 'Eje castizo y fincas clásicas: Hortaleza, Fuencarral, Gravina y Libertad', 'Portales protegidos y puertas de madera maciza del siglo XIX. Abrimos con limpieza, sin astillar la hoja ni el marco, y reforzamos con cerrojos suplementarios antibumping que respetan la carpintería original.', array( 'cerrojos-antibumping-chueca', 'Cerrojos antibumping' ) ),
	array( 'sage', 'Eje comercial y galerías: Barquillo, Fernando VI y Augusto Figueroa', 'Galerías de arte, zapaterías, tiendas independientes y oficinas. Trabajamos cerraduras de perfil estrecho en puertas de aluminio y vidrio y persianas metálicas de escaparate.', array( 'cambio-cerradura-chueca', 'Cambio de cerraduras' ) ),
	array( 'plum', 'Eje gastronómico y nocturno: Mercado de San Antón, Plaza del Rey e Infantas', 'Restaurantes, cafés y locales con cierre tardío. Reparamos de urgencia cierres enrollables, ejes, muelles y candados de suelo para que el local pueda cerrar esa misma noche.', array( 'cierres-metalicos-chueca', 'Cierres metálicos' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ccm-section ccm-map-section","anchor":"cobertura"} -->
<section id="cobertura" class="wp-block-group alignfull ccm-section ccm-map-section"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Mapa editorial · 28004</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cerrajeros en todo Chueca: calles, plazas y cuatro ejes del barrio</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Cubrimos todo el perímetro de Chueca, en el barrio de Justicia del distrito Centro: de la calle de Fernando VI, al norte, a la Gran Vía, al sur; y de la calle del Barquillo, al este, a las calles de Hortaleza y Fuencarral, al oeste.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ccm-map-grid"} -->
<div class="wp-block-group ccm-map-grid"><!-- wp:html -->
<figure class="ccm-map-fig"><?php echo file_get_contents( get_theme_file_path( 'assets/img/mapa-chueca.svg' ) ); // phpcs:ignore ?><figcaption>Esquema sin escala del perímetro de Chueca.</figcaption></figure>
<!-- /wp:html -->

<!-- wp:group {"className":"ccm-ejes"} -->
<div class="wp-block-group ccm-ejes"><?php foreach ( $ccm_ejes as $ccm_e ) : ?>
<!-- wp:group {"className":"ccm-eje ccm-eje--<?php echo esc_attr( $ccm_e[0] ); ?>"} -->
<div class="wp-block-group ccm-eje ccm-eje--<?php echo esc_attr( $ccm_e[0] ); ?>"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $ccm_e[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $ccm_e[2] ); ?> <a href="<?php echo esc_url( home_url( '/' . $ccm_e[3][0] . '/' ) ); ?>"><?php echo esc_html( $ccm_e[3][1] ); ?> en Chueca</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
