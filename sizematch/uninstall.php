<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'sizematch_charts' );
delete_option( 'sizematch_disclaimer' );
delete_option( 'sizematch_show_credit' );
delete_post_meta_by_key( '_sizematch_chart' );
