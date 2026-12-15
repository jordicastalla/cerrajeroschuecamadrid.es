<?php
/**
 * Metaboxes nativos: «Encabezado H1 (Banda Superior)» y, sin plugin SEO activo,
 * «Title SEO» y «Meta Description». Metas expuestas en la REST API.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

/** ¿Hay un plugin SEO activo que gestione title, description, canonical, OG y schema base? */
function ccm_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_PRESENT' );
}

function ccm_meta_keys() {
	return array(
		'_ccm_custom_h1' => 'Encabezado H1 (Banda Superior)',
		'_ccm_seo_title' => 'Title SEO',
		'_ccm_seo_desc'  => 'Meta Description',
	);
}

add_action(
	'init',
	function () {
		foreach ( array( 'page', 'post' ) as $type ) {
			foreach ( array_keys( ccm_meta_keys() ) as $key ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'default'           => '',
						'sanitize_callback' => 'sanitize_text_field',
						'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
							return current_user_can( 'edit_post', $post_id );
						},
					)
				);
			}
		}
	}
);

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'page', 'post' ) as $type ) {
			add_meta_box( 'ccm_h1_box', 'Encabezado H1 (Banda Superior)', 'ccm_h1_metabox', $type, 'normal', 'high' );
			if ( ! ccm_seo_plugin_active() ) {
				add_meta_box( 'ccm_seo_box', 'SEO: Title y Meta Description', 'ccm_seo_metabox', $type, 'normal', 'high' );
			}
		}
	}
);

function ccm_h1_metabox( $post ) {
	wp_nonce_field( 'ccm_meta_save', 'ccm_meta_nonce' );
	printf(
		'<p><label for="ccm_custom_h1"><strong>Texto del &lt;h1&gt;</strong></label></p><input type="text" id="ccm_custom_h1" name="_ccm_custom_h1" value="%s" class="widefat" maxlength="120"><p class="description">Si se deja vacío se usa el título de la página. Es el único &lt;h1&gt; y se imprime en la banda superior, antes de la navegación.</p>',
		esc_attr( get_post_meta( $post->ID, '_ccm_custom_h1', true ) )
	);
}

function ccm_seo_metabox( $post ) {
	printf(
		'<p><label for="ccm_seo_title"><strong>Title SEO</strong> (máx. 60 caracteres)</label></p><input type="text" id="ccm_seo_title" name="_ccm_seo_title" value="%s" class="widefat" maxlength="70">' .
		'<p><label for="ccm_seo_desc"><strong>Meta Description</strong> (máx. 155 caracteres)</label></p><textarea id="ccm_seo_desc" name="_ccm_seo_desc" class="widefat" rows="3" maxlength="170">%s</textarea>' .
		'<p class="description">Sin Yoast SEO, Rank Math ni The SEO Framework activos, el tema imprime title, description, canonical, Open Graph, Twitter Cards y JSON-LD.</p>',
		esc_attr( get_post_meta( $post->ID, '_ccm_seo_title', true ) ),
		esc_textarea( get_post_meta( $post->ID, '_ccm_seo_desc', true ) )
	);
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['ccm_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ccm_meta_nonce'] ), 'ccm_meta_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( array_keys( ccm_meta_keys() ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) {
				$value = '_ccm_seo_desc' === $key
					? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) )
					: sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
);
