<?php

/**
 * Fired during plugin deactivation
 *
 * @since      1.0.0
 *
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// Flush rewrite rules if CPTs were used, but we are using custom tables so nothing strictly required here.
        // We typically do NOT drop tables on deactivation to preserve data.
	}

}
