<?php

/**
 * Fired during plugin activation
 *
 * @since      1.0.0
 *
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Activator {

	/**
	 * Create database tables on activation.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

		// 1. Posts Table
		$table_posts = $wpdb->prefix . 'woo_autopublix_posts';
		$sql_posts = "CREATE TABLE $table_posts (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			content longtext,
			platforms longtext, -- JSON
			media_files longtext, -- JSON configuration
			settings longtext, -- JSON
			location varchar(255),
			campaign_url varchar(255),
			is_ai_generated tinyint(1) DEFAULT 0,
			post_status varchar(50) DEFAULT 'draft' NOT NULL,
			scheduled_at datetime DEFAULT NULL,
			published_at datetime DEFAULT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
			PRIMARY KEY  (id),
			KEY post_status (post_status)
		) $charset_collate;";
		dbDelta( $sql_posts );

		// 2. Automations Table
		$table_automations = $wpdb->prefix . 'woo_autopublix_automations';
		$sql_automations = "CREATE TABLE $table_automations (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			name varchar(255) NOT NULL,
			platform varchar(50) NOT NULL,
			type varchar(50) NOT NULL,
			status varchar(20) DEFAULT 'draft' NOT NULL,
			config longtext NOT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
			PRIMARY KEY  (id)
		) $charset_collate;";
		dbDelta( $sql_automations );

        // 3. Analytics/Logs Table (Optional, for future)
        $table_logs = $wpdb->prefix . 'woo_autopublix_logs';
		$sql_logs = "CREATE TABLE $table_logs (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			reference_id bigint(20) NOT NULL,
            reference_type varchar(50) NOT NULL, -- 'post' or 'automation'
			event_type varchar(50) NOT NULL,
			message longtext,
			created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
			PRIMARY KEY  (id),
            KEY reference_index (reference_id, reference_type)
		) $charset_collate;";
		dbDelta( $sql_logs );

		// 4. Tags Table
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-tag-manager.php';
		Woo_Autopublix_Tag_Manager::create_table();
	}

}
