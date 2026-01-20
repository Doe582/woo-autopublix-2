<?php
class Woo_Autopublix_i18n {
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'woo-autopublix',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);
	}
}
