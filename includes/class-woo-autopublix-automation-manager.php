<?php

/**
 * The manager for Automation-related functionality.
 *
 * @since      1.0.0
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Automation_Manager {

	/**
	 * The table name for automations.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $table_name    The name of the database table.
	 */
	private $table_name;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		global $wpdb;
		$this->table_name = $wpdb->prefix . 'woo_autopublix_automations';
	}

	/**
	 * Create a new automation.
	 *
	 * @since    1.0.0
	 * @param    array    $data    The automation data.
	 * @return   int|false         The ID of the inserted automation, or false on failure.
	 */
	public function create_automation( $data ) {
		global $wpdb;

		$defaults = array(
			'name'       => 'Untitled Automation',
			'type'       => 'custom',
			'platform'   => 'instagram',
			'trigger'    => '',
			'actions'    => '',
			'status'     => 'inactive',
			'created_at' => current_time( 'mysql' ),
			'updated_at' => current_time( 'mysql' ),
		);

		$data = wp_parse_args( $data, $defaults );

		// Sanitize
		$data['name']     = sanitize_text_field( $data['name'] );
		$data['type']     = sanitize_text_field( $data['type'] );
		$data['platform'] = sanitize_text_field( $data['platform'] );
		// Trigger/Actions likely JSON, store as string
		if ( isset( $data['trigger'] ) && is_array( $data['trigger'] ) ) {
			$data['trigger'] = json_encode( $data['trigger'] );
		}
		if ( isset( $data['actions'] ) && is_array( $data['actions'] ) ) {
			$data['actions'] = json_encode( $data['actions'] );
		}
		
		$format = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' );

		$inserted = $wpdb->insert( $this->table_name, $data, $format );

		if ( $inserted ) {
			return $wpdb->insert_id;
		}

		return false;
	}

	/**
	 * Get automations with pagination.
	 *
	 * @since    1.0.0
	 * @param    int      $limit     Number of items to retrieve.
	 * @param    int      $offset    Offset for pagination.
	 * @param    array    $filters   Optional filters.
	 * @return   array               Array of automations and existing count.
	 */
	public function get_automations( $limit = 10, $offset = 0, $filters = array() ) {
		global $wpdb;

		$sql = "SELECT * FROM $this->table_name";
		$where = array();
		
		if ( ! empty( $filters['status'] ) ) {
			$where[] = $wpdb->prepare( "status = %s", $filters['status'] );
		}
		
		if ( ! empty( $where ) ) {
			$sql .= " WHERE " . implode( ' AND ', $where );
		}

		$sql .= " ORDER BY created_at DESC";
		$sql .= $wpdb->prepare( " LIMIT %d OFFSET %d", $limit, $offset );

		$results = $wpdb->get_results( $sql, ARRAY_A );

		// Get total count for pagination
		$count_sql = "SELECT COUNT(*) FROM $this->table_name";
		if ( ! empty( $where ) ) {
			$count_sql .= " WHERE " . implode( ' AND ', $where );
		}
		$total = $wpdb->get_var( $count_sql );

		// Decode JSON fields
		foreach ( $results as &$item ) {
			$item['trigger'] = json_decode( $item['trigger'], true );
			$item['actions'] = json_decode( $item['actions'], true );
		}

		return array(
			'data'  => $results,
			'total' => (int) $total
		);
	}

	/**
	 * Update an existing automation.
	 */
	public function update_automation( $id, $data ) {
		global $wpdb;

		$data['updated_at'] = current_time( 'mysql' );
		
		return $wpdb->update(
			$this->table_name,
			$data,
			array( 'id' => $id )
		);
	}

	/**
	 * Delete an automation.
	 *
	 * @since    1.0.0
	 * @param    int    $id    Automation ID.
	 * @return   bool          True on success, false on failure.
	 */
	public function delete_automation( $id ) {
		global $wpdb;
		$deleted = $wpdb->delete(
			$this->table_name,
			array( 'id' => $id ),
			array( '%d' )
		);
		return (bool) $deleted;
	}

	/**
	 * Get analytics stats for automations (Mocked for now, to replicate frontend logic).
	 *
	 * @since    1.0.0
	 * @return   array    Stats data matching React structure.
	 */
	public function get_stats() {
		// In a real scenario, this would aggregate data from an activities/logs table
		// For now, we return structure matching the React app's expectation
		return array(
			'today' => array(
				'activeAutomations' => 5,
				'totalTriggers' => 120,
				'dmsSent' => 45,
				'conversions' => 12,
				'commentsSent' => 30
			),
			'yesterday' => array(
				'activeAutomations' => 5,
				'totalTriggers' => 100,
				'dmsSent' => 40,
				'conversions' => 10,
				'commentsSent' => 25
			),
			'total' => array(
				'activeAutomations' => 5,
				'totalTriggers' => 1250,
				'dmsSent' => 450,
				'conversions' => 120,
				'commentsSent' => 300
			),
			'percentageChange' => array(
				'activeAutomations' => 0,
				'totalTriggers' => 20,
				'dmsSent' => 12.5,
				'conversions' => 20,
				'commentsSent' => 20
			)
		);
	}
}
