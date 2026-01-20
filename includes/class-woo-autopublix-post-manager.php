<?php

/**
 * Handles Post CRUD operations
 *
 * @since      1.0.0
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Post_Manager {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'woo_autopublix_posts';
    }

    /**
     * Create a new post
     *
     * @param array $data Post data
     * @return int|false ID on success, false on failure
     */
    public function create_post($data) {
        global $wpdb;

        $defaults = [
            'content' => '',
            'platforms' => '{}',
            'media_files' => '[]',
            'settings' => '{}',
            'location' => '',
            'campaign_url' => '',
            'is_ai_generated' => 0,
            'post_status' => 'draft',
            'scheduled_at' => null,
            'published_at' => null,
            'created_at' => current_time('mysql'),
        ];

        $data = wp_parse_args($data, $defaults);
        
        // Ensure JSON fields are strings
        if (is_array($data['platforms'])) $data['platforms'] = json_encode($data['platforms']);
        if (is_array($data['media_files'])) $data['media_files'] = json_encode($data['media_files']);
        if (is_array($data['settings'])) $data['settings'] = json_encode($data['settings']);

        $format = ['%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s'];
        
        $inserted = $wpdb->insert($this->table_name, $data, $format);

        if ($inserted) {
            return $wpdb->insert_id;
        }
        return false;
    }

    /**
     * Update an existing post
     *
     * @param int $id Post ID
     * @param array $data Update data
     * @return bool|int False on error, rows affected integer on success
     */
    public function update_post($id, $data) {
        global $wpdb;

        // Ensure JSON fields are strings if present
        if (isset($data['platforms']) && is_array($data['platforms'])) $data['platforms'] = json_encode($data['platforms']);
        if (isset($data['media_files']) && is_array($data['media_files'])) $data['media_files'] = json_encode($data['media_files']);
        if (isset($data['settings']) && is_array($data['settings'])) $data['settings'] = json_encode($data['settings']);

        $data['updated_at'] = current_time('mysql');
        
        return $wpdb->update($this->table_name, $data, ['id' => $id]);
    }

    /**
     * Delete a post
     *
     * @param int $id Post ID
     * @return bool|int
     */
    public function delete_post($id) {
        global $wpdb;
        return $wpdb->delete($this->table_name, ['id' => $id]);
    }

    /**
     * Get posts with filters
     *
     * @param array $args
     * @return array
     */
    public function get_posts($args = []) {
        global $wpdb;

        $defaults = [
            'status' => 'all',
            'limit' => 10,
            'offset' => 0,
            'orderby' => 'created_at',
            'order' => 'DESC'
        ];
        $args = wp_parse_args($args, $defaults);

        $where = "WHERE 1=1";
        if ($args['status'] !== 'all') {
            $where .= $wpdb->prepare(" AND post_status = %s", $args['status']);
        }

        $orderby = esc_sql($args['orderby']);
        $order = esc_sql($args['order']);
        $limit = intval($args['limit']);
        $offset = intval($args['offset']);

        $sql = "SELECT * FROM {$this->table_name} $where ORDER BY $orderby $order LIMIT $limit OFFSET $offset";
        
        $results = $wpdb->get_results($sql, ARRAY_A);

        return $results ? $results : [];
    }

    /**
     * Get total count of posts
     * 
     * @param string $status
     * @return int
     */
    public function get_count($status = 'all') {
        global $wpdb;
        $where = "WHERE 1=1";
        if ($status !== 'all') {
            $where .= $wpdb->prepare(" AND post_status = %s", $status);
        }
        return (int) $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name} $where");
    }

    /**
     * Get single post by ID
     */
    public function get_post($id) {
        global $wpdb;
        $sql = $wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $id);
        return $wpdb->get_row($sql, ARRAY_A);
    }
}
