<?php

class Woo_Autopublix_Tag_Manager {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'autopublix_tags';
    }

    /**
     * Get all tags
     */
    public function get_tags($args = array()) {
        global $wpdb;

        $defaults = array(
            'search' => '',
            'orderby' => 'created_at',
            'order' => 'DESC',
            'limit' => -1,
            'offset' => 0
        );

        $args = wp_parse_args($args, $defaults);

        $where = "WHERE 1=1";
        
        if (!empty($args['search'])) {
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $where .= $wpdb->prepare(" AND (name LIKE %s OR slug LIKE %s)", $search, $search);
        }

        $orderby = sanitize_sql_orderby($args['orderby'] . ' ' . $args['order']);
        
        $limit_sql = '';
        if ($args['limit'] > 0) {
            $limit_sql = $wpdb->prepare(" LIMIT %d OFFSET %d", $args['limit'], $args['offset']);
        }

        $sql = "SELECT * FROM {$this->table_name} {$where} ORDER BY {$orderby}{$limit_sql}";
        
        return $wpdb->get_results($sql, ARRAY_A);
    }

    /**
     * Get tag by ID
     */
    public function get_tag($id) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $id),
            ARRAY_A
        );
    }

    /**
     * Get tag by slug
     */
    public function get_tag_by_slug($slug) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM {$this->table_name} WHERE slug = %s", $slug),
            ARRAY_A
        );
    }

    /**
     * Create a new tag
     */
    public function create_tag($data) {
        global $wpdb;

        // Validate required fields
        if (empty($data['name'])) {
            return new WP_Error('missing_name', 'Tag name is required');
        }

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generate_slug($data['name']);
        } else {
            $data['slug'] = sanitize_title($data['slug']);
        }

        // Check if slug already exists
        if ($this->get_tag_by_slug($data['slug'])) {
            return new WP_Error('duplicate_slug', 'A tag with this slug already exists');
        }

        $insert_data = array(
            'name' => sanitize_text_field($data['name']),
            'slug' => $data['slug'],
            'description' => isset($data['description']) ? sanitize_textarea_field($data['description']) : '',
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        );

        $result = $wpdb->insert($this->table_name, $insert_data);

        if ($result === false) {
            return new WP_Error('db_error', 'Failed to create tag');
        }

        return $this->get_tag($wpdb->insert_id);
    }

    /**
     * Update a tag
     */
    public function update_tag($id, $data) {
        global $wpdb;

        $existing_tag = $this->get_tag($id);
        if (!$existing_tag) {
            return new WP_Error('not_found', 'Tag not found');
        }

        $update_data = array(
            'updated_at' => current_time('mysql')
        );

        if (isset($data['name'])) {
            $update_data['name'] = sanitize_text_field($data['name']);
        }

        if (isset($data['slug'])) {
            $new_slug = sanitize_title($data['slug']);
            // Check if slug is taken by another tag
            $existing = $this->get_tag_by_slug($new_slug);
            if ($existing && $existing['id'] != $id) {
                return new WP_Error('duplicate_slug', 'A tag with this slug already exists');
            }
            $update_data['slug'] = $new_slug;
        }

        if (isset($data['description'])) {
            $update_data['description'] = sanitize_textarea_field($data['description']);
        }

        $result = $wpdb->update(
            $this->table_name,
            $update_data,
            array('id' => $id)
        );

        if ($result === false) {
            return new WP_Error('db_error', 'Failed to update tag');
        }

        return $this->get_tag($id);
    }

    /**
     * Delete a tag
     */
    public function delete_tag($id) {
        global $wpdb;

        $tag = $this->get_tag($id);
        if (!$tag) {
            return new WP_Error('not_found', 'Tag not found');
        }

        $result = $wpdb->delete($this->table_name, array('id' => $id));

        if ($result === false) {
            return new WP_Error('db_error', 'Failed to delete tag');
        }

        return true;
    }

    /**
     * Get tag count
     */
    public function get_count($search = '') {
        global $wpdb;

        $where = "WHERE 1=1";
        
        if (!empty($search)) {
            $search = '%' . $wpdb->esc_like($search) . '%';
            $where .= $wpdb->prepare(" AND (name LIKE %s OR slug LIKE %s)", $search, $search);
        }

        return (int) $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name} {$where}");
    }

    /**
     * Generate slug from name
     */
    private function generate_slug($name) {
        $slug = sanitize_title($name);
        
        // Ensure uniqueness
        $original_slug = $slug;
        $counter = 1;
        
        while ($this->get_tag_by_slug($slug)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * Create tags table
     */
    public static function create_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'autopublix_tags';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            slug varchar(255) NOT NULL,
            description text,
            created_at datetime NOT NULL,
            updated_at datetime NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY slug (slug),
            KEY name (name)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
