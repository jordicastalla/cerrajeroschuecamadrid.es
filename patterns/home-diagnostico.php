<?php
/**
 * Title: Home · Tabla diagnóstica de puertas y cierres en Chueca
 * Slug: ccm/home-diagnostico
 * Categories: ccm
 * Inserter: yes
 */
$ccm_rows = array(
	array( 'Puerta de madera maciza de finca antigua', 'Hortaleza, Gravina, Libertad', 'Cerradura embutida antigua que no gira o llave partida dentro', 'Apertura no destructiva y cerradura de seguridad adaptada al hueco original' ),
	array( 'Puerta blindada de piso de alquiler', 'Plaza de Chueca, Pedro Zerolo, San Marcos', 'Puerta cerrada de golpe con las llaves dentro; bombín sin protección', 'Apertura urgente y bombín antibumping con llaves nuevas' ),
	array( 'Portal comunitario', 'Fuencarral, Augusto Figueroa', 'Cerradero desajustado o cerradura de portal desgastada', 'Ajuste del cerradero o cambio de cerradura coordinado con la comunidad' ),
	array( 'Puerta de local o galería de perfil estrecho', 'Barquillo, Fernando VI', 'Cerradura de perfil estrecho bloqueada o con el resbalón roto', 'Reparación o sustitución del mecanismo de perfil estrecho' ),
	array( 'Cierre metálico enrollable', 'Mercado de San Antón, Augusto Figueroa, Plaza del Rey', 'Persiana atascada, muelles vencidos o candado de suelo forzado', 'Apertura de urgencia, cambio de candados y reparación de eje, guías o lamas' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ccm-section ccm-diag"} -->
<section class="wp-block-group alignfull ccm-section ccm-diag"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Diagnóstico rápido</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Tabla diagnóstica de puertas y cierres en Chueca</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Las averías que más vemos en el barrio, dónde suelen aparecer y cómo las resolvemos. Si reconoces tu caso, dínoslo al llamar: así llegamos con la pieza adecuada.</p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"ccm-table"} -->
<figure class="wp-block-table ccm-table"><table><thead><tr><th>Tipo de acceso</th><th>Calle o entorno habitual</th><th>Avería frecuente</th><th>Solución recomendada</th></tr></thead><tbody><?php foreach ( $ccm_rows as $ccm_r ) : ?><tr><td><?php echo esc_html( $ccm_r[0] ); ?></td><td><?php echo esc_html( $ccm_r[1] ); ?></td><td><?php echo esc_html( $ccm_r[2] ); ?></td><td><?php echo esc_html( $ccm_r[3] ); ?></td></tr><?php endforeach; ?></tbody></table></figure>
<!-- /wp:table --></section>
<!-- /wp:group -->
