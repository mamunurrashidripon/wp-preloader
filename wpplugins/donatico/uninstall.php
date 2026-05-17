<?php
/**
 * Fired when the plugin is uninstalled (deleted) from the WP admin.
 *
 * Removes all plugin options and database tables.
 * Deactivation cleanup (cron events, rewrite flush) is handled by Deactivator.
 *
 * @package Donatico
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Remove all plugin options.
$option_keys = array(
	'donatico_version',
	'donatico_db_version',
	'donatico_currency',
	'donatico_preset_amounts',
	'donatico_stripe_test_mode',
	'donatico_stripe_test_publishable_key',
	'donatico_stripe_test_secret_key',
	'donatico_stripe_live_publishable_key',
	'donatico_stripe_live_secret_key',
	'donatico_stripe_webhook_secret',
	'donatico_form_layout',
	'donatico_goal_amount',
	'donatico_notify_admin',
	'donatico_notify_donor',
);

foreach ( $option_keys as $key ) {
	delete_option( $key );
}

// Drop donations table.
$table = $wpdb->prefix . 'donatico_donations';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query( "DROP TABLE IF EXISTS `{$table}`" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
