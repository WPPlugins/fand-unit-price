<?php
/**
 * Uninstall Fand Unit Price: remove the plugin settings.
 * Net quantities saved on products are kept.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'fandup_mass_ref' );
delete_option( 'fandup_volume_ref' );
delete_option( 'fandup_format' );
