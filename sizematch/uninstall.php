<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'sizematch_charts' );
delete_option( 'sizematch_disclaimer' );
delete_post_meta_by_key( '_sizematch_chart' );
