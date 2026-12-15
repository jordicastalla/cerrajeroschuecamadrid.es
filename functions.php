<?php
/**
 * Cerrajeros Chueca Madrid — funciones del tema FSE.
 *
 * @package cerrajeros-chueca
 */

defined( 'ABSPATH' ) || exit;

define( 'CCM_VERSION', '1.0.0' );
define( 'CCM_DIR', get_template_directory() );

require_once CCM_DIR . '/inc/data.php';
require_once CCM_DIR . '/inc/setup.php';
require_once CCM_DIR . '/inc/performance.php';
require_once CCM_DIR . '/inc/blocks.php';
require_once CCM_DIR . '/inc/content/builder.php';
require_once CCM_DIR . '/inc/meta.php';
require_once CCM_DIR . '/inc/seo.php';
require_once CCM_DIR . '/inc/schema.php';
require_once CCM_DIR . '/inc/importer.php';
