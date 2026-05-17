<?php
/**
 * Database table definitions and creation.
 *
 * @package Donatico\Database
 */

declare(strict_types=1);

namespace Donatico\Database;

/**
 * Manages the creation and upgrade of Donatico's custom database tables
 * using WordPress's dbDelta() for safe, idempotent schema migrations.
 */
class Schema {

	/** Name of the donations table (without prefix). */
	const TABLE_DONATIONS = 'donatico_donations';

	/**
	 * Create or upgrade all plugin tables.
	 *
	 * Safe to call on every activation — dbDelta only applies changes.
	 *
	 * @return void
	 */
	public static function createTables(): void {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		dbDelta( self::donationsTableSql( $wpdb->prefix, $charset_collate ) );

		update_option( 'donatico_db_version', DONATICO_VERSION );
	}

	/**
	 * Return the SQL for the donations table.
	 *
	 * @param string $prefix           WordPress table prefix.
	 * @param string $charset_collate  Charset/collation string from $wpdb.
	 * @return string
	 */
	private static function donationsTableSql( string $prefix, string $charset_collate ): string {
		$table = $prefix . self::TABLE_DONATIONS;

		// dbDelta requires two spaces after PRIMARY KEY and one space before
		// each field definition. Do not reformat this heredoc.
		return "CREATE TABLE {$table} (
  id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  donor_name VARCHAR(255) NOT NULL DEFAULT '',
  donor_email VARCHAR(255) NOT NULL DEFAULT '',
  amount INT(11) NOT NULL DEFAULT 0,
  currency VARCHAR(3) NOT NULL DEFAULT 'USD',
  message TEXT,
  is_anonymous TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
  stripe_session_id VARCHAR(255) DEFAULT NULL,
  stripe_payment_intent_id VARCHAR(255) DEFAULT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY status (status),
  KEY donor_email (donor_email),
  KEY created_at (created_at)
) {$charset_collate};";
	}

	/**
	 * Return the fully-qualified donations table name.
	 *
	 * @return string
	 */
	public static function donationsTable(): string {
		global $wpdb;
		return $wpdb->prefix . self::TABLE_DONATIONS;
	}
}
