<?php

class Woo_Autopublix_Admin {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	public function enqueue_styles() {
		// Enqueue the ported Tailwind CSS
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/woo-autopublix-admin.css', array(), $this->version, 'all' );
	}

	public function enqueue_scripts() {
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/woo-autopublix-admin.js', array( 'jquery' ), $this->version, false );
        
        // Enqueue theme switcher
        wp_enqueue_script( $this->plugin_name . '-theme', plugin_dir_url( __FILE__ ) . 'js/theme-switcher.js', array( 'jquery' ), $this->version, false );
        
        // Enqueue tags functionality
        wp_enqueue_script( $this->plugin_name . '-tags', plugin_dir_url( __FILE__ ) . 'js/tags.js', array( 'jquery' ), $this->version, false );
        
        // Enqueue dashboard functionality
        wp_enqueue_script( $this->plugin_name . '-dashboard', plugin_dir_url( __FILE__ ) . 'js/dashboard.js', array( 'jquery' ), $this->version, false );
        
        // Localize script for AJAX calls
        wp_localize_script( $this->plugin_name, 'wooAutopublix', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'woo-autopublix-nonce' )
        ));
	}

    public function add_plugin_admin_menu() {
        add_menu_page(
            'Autopublix', 
            'Autopublix', 
            'manage_options', 
            'woo-autopublix', 
            array($this, 'display_plugin_dashboard'), 
            'dashicons-chart-area', 
            6
        );
    }

    public function display_plugin_dashboard() {
        // Handle subpage routing via query param
        $subpage = isset($_GET['subpage']) ? sanitize_text_field($_GET['subpage']) : 'dashboard';

        // Load the main wrapper, which will direct to proper partial
        include_once plugin_dir_path( __FILE__ ) . 'partials/woo-autopublix-admin-display.php';
    }

    /**
     * AJAX Handler for Creating/Updating Post
     */
    public function ajax_create_post() {
        // Check Nonce
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        // Check Permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => 'Permission denied' ) );
        }

        $post_manager = new Woo_Autopublix_Post_Manager();
        
        // Sanitize and Prepare Data
        $content = isset($_POST['content']) ? wp_kses_post($_POST['content']) : '';
        $platforms = isset($_POST['platforms']) ? $_POST['platforms'] : []; // Array
        $status = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : 'draft';
        $location = isset($_POST['location']) ? sanitize_text_field($_POST['location']) : '';
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

        $data = [
            'content' => $content,
            'platforms' => $platforms, // Manager handles JSON encoding
            'post_status' => $status,
            'location' => $location,
            // 'media_files' => ... handle media later
        ];

        if ($id > 0) {
            $updated = $post_manager->update_post($id, $data);
            if ($updated !== false) {
                wp_send_json_success( array( 'message' => 'Post updated successfully', 'id' => $id ) );
            } else {
                wp_send_json_error( array( 'message' => 'Failed to update post' ) );
            }
        } else {
            $new_id = $post_manager->create_post($data);
            if ($new_id) {
                wp_send_json_success( array( 'message' => 'Post created successfully', 'id' => $new_id ) );
            } else {
                 wp_send_json_error( array( 'message' => 'Failed to create post' ) );
            }
        }
    }

    /**
     * AJAX Handler for Deleting Post
     */
    public function ajax_delete_post() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => 'Permission denied' ) );
        }

        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id <= 0) wp_send_json_error( array( 'message' => 'Invalid ID' ) );

        $post_manager = new Woo_Autopublix_Post_Manager();
        $result = $post_manager->delete_post($id);

        if ($result !== false) {
            wp_send_json_success( array( 'message' => 'Deleted' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Delete failed' ) );
        }
    }

    /**
     * AJAX Handler: Create Automation
     */
    public function ajax_create_automation() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $manager = new Woo_Autopublix_Automation_Manager();
        $id = $manager->create_automation( $_POST );

        if ( $id ) {
            wp_send_json_success( array( 'id' => $id, 'message' => 'Automation created successfully' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to create automation' ) );
        }
    }

    /**
     * AJAX Handler: Delete Automation
     */
    public function ajax_delete_automation() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $manager = new Woo_Autopublix_Automation_Manager();
        $deleted = $manager->delete_automation( $id );

        if ( $deleted ) {
            wp_send_json_success( array( 'id' => $id, 'message' => 'Automation deleted successfully' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to delete automation' ) );
        }
    }

    /**
     * AJAX Handler: Update Automation Status
     */
    public function ajax_update_automation_status() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $status = isset( $_POST['status'] ) ? sanitize_text_field( $_POST['status'] ) : 'draft';
        
        $manager = new Woo_Autopublix_Automation_Manager();
        $updated = $manager->update_automation( $id, array( 'status' => $status ) );

        if ( $updated !== false ) {
            wp_send_json_success( array( 'message' => 'Automation status updated' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to update status' ) );
        }
    }

    /**
     * AJAX Handler: Update Profile
     */
    public function ajax_update_profile() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $user_id = get_current_user_id();
        $manager = new Woo_Autopublix_Settings_Manager();
        $updated = $manager->update_profile( $user_id, $_POST );

        if ( $updated ) {
            wp_send_json_success( array( 'message' => 'Profile updated successfully' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to update profile' ) );
        }
    }

    /**
     * AJAX Handler: Update Business Info
     */
    public function ajax_update_business() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $user_id = get_current_user_id();
        $manager = new Woo_Autopublix_Settings_Manager();
        $updated = $manager->update_business_info( $user_id, $_POST );

        if ( $updated ) {
            wp_send_json_success( array( 'message' => 'Business info updated successfully' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to update business info' ) );
        }
    }

    /**
     * AJAX Handler: Update Timezone
     */
    public function ajax_update_timezone() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $user_id = get_current_user_id();
        $manager = new Woo_Autopublix_Settings_Manager();
        $updated = $manager->update_timezone( $user_id, $_POST );

        if ( $updated ) {
            wp_send_json_success( array( 'message' => 'Timezone updated successfully' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to update timezone' ) );
        }
    }

    /**
     * AJAX Handler: Get Tags
     */
    public function ajax_get_tags() {
        if ( ! isset( $_GET['nonce'] ) || ! wp_verify_nonce( $_GET['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $manager = new Woo_Autopublix_Tag_Manager();
        $search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
        
        $tags = $manager->get_tags(array('search' => $search));
        $total = $manager->get_count($search);

        wp_send_json_success( array(
            'tags' => $tags,
            'total' => $total
        ) );
    }

    /**
     * AJAX Handler: Create Tag
     */
    public function ajax_create_tag() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $manager = new Woo_Autopublix_Tag_Manager();
        $result = $manager->create_tag($_POST);

        if (is_wp_error($result)) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        } else {
            wp_send_json_success( array(
                'message' => 'Tag created successfully',
                'tag' => $result
            ) );
        }
    }

    /**
     * AJAX Handler: Update Tag
     */
    public function ajax_update_tag() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $tag_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if (!$tag_id) {
            wp_send_json_error( array( 'message' => 'Invalid tag ID' ) );
        }

        $manager = new Woo_Autopublix_Tag_Manager();
        $result = $manager->update_tag($tag_id, $_POST);

        if (is_wp_error($result)) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        } else {
            wp_send_json_success( array(
                'message' => 'Tag updated successfully',
                'tag' => $result
            ) );
        }
    }

    /**
     * AJAX Handler: Delete Tag
     */
    public function ajax_delete_tag() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $tag_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if (!$tag_id) {
            wp_send_json_error( array( 'message' => 'Invalid tag ID' ) );
        }

        $manager = new Woo_Autopublix_Tag_Manager();
        $result = $manager->delete_tag($tag_id);

        if (is_wp_error($result)) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        } else {
            wp_send_json_success( array( 'message' => 'Tag deleted successfully' ) );
        }
    }

    /**
     * AJAX Handler: Get Dashboard Stats
     */
    public function ajax_get_dashboard_stats() {
        if ( ! isset( $_GET['nonce'] ) || ! wp_verify_nonce( $_GET['nonce'], 'woo-autopublix-nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
        }

        $analytics = new Woo_Autopublix_Analytics_Manager();
        $stats = $analytics->get_dashboard_stats();

        wp_send_json_success( $stats );
    }
}
