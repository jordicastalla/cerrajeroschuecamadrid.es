<?php
/**
 * Title: Pie de página
 * Slug: ccm/footer
 * Categories: ccm
 * Inserter: no
 */
$ccm_links = '';
foreach ( ccm_services() as $ccm_slug => $ccm_s ) {
	$ccm_links .= '<li><a href="' . esc_url( home_url( '/' . $ccm_slug . '/' ) ) . '">' . esc_html( $ccm_s[0] ) . ' en Chueca</a></li>';
}
?>
<!-- wp:group {"className":"ccm-footer__in"} -->
<div class="wp-block-group ccm-footer__in"><!-- wp:group {"className":"ccm-footer__col ccm-footer__brand"} -->
<div class="wp-block-group ccm-footer__col ccm-footer__brand"><!-- wp:html -->
<a class="ccm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo ccm_logo_img( 96, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="ccm-brand__name">Cerrajeros Chueca<span class="ccm-brand__sub">Puertas abiertas en Chueca</span></span></a>
<!-- /wp:html -->

<!-- wp:pattern {"slug":"ccm/nap-contacto"} /--></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="ccm-footer__col"><div class="footer-heading">Servicios en Chueca</div><ul class="ccm-footer__list"><?php echo $ccm_links; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul></div>
<!-- /wp:html -->

<!-- wp:html -->
<div class="ccm-footer__col"><div class="footer-heading">Cerrajeros Chueca</div><ul class="ccm-footer__list"><li><a href="<?php echo esc_url( home_url( '/quienes-somos/' ) ); ?>">Quiénes Somos</a></li><li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog de seguridad</a></li><li><a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Contacto 24h</a></li></ul></div>
<!-- /wp:html -->

<!-- wp:html -->
<div class="ccm-footer__bottom"><ul class="ccm-footer__legal"><li><a href="#">Aviso Legal</a></li><li><a href="#">Política de Privacidad</a></li><li><a href="#">Política de Cookies</a></li></ul><p class="ccm-footer__credit">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Cerrajeros Chueca Madrid · Desarrollado por <a href="https://www.diania.dev/" target="_blank" rel="noopener">Diània</a></p></div>
<a class="ccm-sticky-cta" href="tel:+34919930817">Cerrajeros Chueca 24h · 919 930 817</a>
<!-- /wp:html --></div>
<!-- /wp:group -->
