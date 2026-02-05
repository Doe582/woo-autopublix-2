<?php

class Woo_Autopublix_Core {

	protected $loader;
	protected $plugin_name;
	protected $version;

	public function __construct() {
		$this->plugin_name = 'woo-autopublix';
		$this->version     = '1.0.0';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
	}

	private function load_dependencies() {
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-post-manager.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-automation-manager.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-analytics-manager.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-subscription-manager.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-settings-manager.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-tag-manager.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-i18n.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-loader.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-woo-autopublix-icons.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-woo-autopublix-admin.php';

		$this->loader = new Woo_Autopublix_Loader();
	}

	private function set_locale() {
		$plugin_i18n = new Woo_Autopublix_i18n();
		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	private function define_admin_hooks() {
		$plugin_admin = new Woo_Autopublix_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_plugin_admin_menu' );
        
        // AJAX Hooks
        $this->loader->add_action( 'wp_ajax_woo_autopublix_create_post', $plugin_admin, 'ajax_create_post' );
        $this->loader->add_action( 'wp_ajax_woo_autopublix_delete_post', $plugin_admin, 'ajax_delete_post' );

		// Automation AJAX
		$this->loader->add_action( 'wp_ajax_woo_autopublix_create_automation', $plugin_admin, 'ajax_create_automation' );
		$this->loader->add_action( 'wp_ajax_woo_autopublix_delete_automation', $plugin_admin, 'ajax_delete_automation' );
		$this->loader->add_action( 'wp_ajax_woo_autopublix_update_automation_status', $plugin_admin, 'ajax_update_automation_status' );

		// Settings AJAX
		$this->loader->add_action( 'wp_ajax_woo_autopublix_update_profile', $plugin_admin, 'ajax_update_profile' );
		$this->loader->add_action( 'wp_ajax_woo_autopublix_update_business', $plugin_admin, 'ajax_update_business' );
		$this->loader->add_action( 'wp_ajax_woo_autopublix_update_timezone', $plugin_admin, 'ajax_update_timezone' );

		// Tags AJAX
		$this->loader->add_action( 'wp_ajax_get_tags', $plugin_admin, 'ajax_get_tags' );
		$this->loader->add_action( 'wp_ajax_create_tag', $plugin_admin, 'ajax_create_tag' );
		$this->loader->add_action( 'wp_ajax_update_tag', $plugin_admin, 'ajax_update_tag' );
		$this->loader->add_action( 'wp_ajax_delete_tag', $plugin_admin, 'ajax_delete_tag' );

		// Dashboard AJAX
		$this->loader->add_action( 'wp_ajax_get_dashboard_stats', $plugin_admin, 'ajax_get_dashboard_stats' );
		
		// Analytics/Data AJAX (if needed for client-side fetch, though we might use direct PHP in templates)
		// $this->loader->add_action( 'wp_ajax_woo_autopublix_get_analytics', $plugin_admin, 'ajax_get_analytics' );
	}

	public function run() {
		$this->loader->run();
	}

	public function get_plugin_name() {
		return $this->plugin_name;
	}

	public function get_version() {
		return $this->version;
	}
}
