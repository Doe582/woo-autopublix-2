<?php

/**
 * The manager for Analytics-related functionality.
 *
 * @since      1.0.0
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Analytics_Manager {

	/**
	 * Get Engagement Rate summary.
	 *
	 * @param string $period Time range (7days, 30days, etc).
	 * @return array Analytics data.
	 */
	public function get_engagement_summary( $period = '30days' ) {
		// Mock logic to simulate different periods
		$multiplier = 1;
		if ( $period === '7days' ) $multiplier = 0.25;
		if ( $period === '90days' ) $multiplier = 3;
		
		return array(
			'stats' => array(
				array(
					'label' => 'Total Reach',
					'value' => floor( 1540 * $multiplier ),
					'change' => 'Based on Last ' . $period,
					'icon' => 'user',
					'bg_color' => 'bg-purple-100 dark:bg-purple-900/20',
					'icon_color' => 'text-purple-600 dark:text-purple-400'
				),
				array(
					'label' => 'Engagement Rate',
					'value' => '414.29%',
					'change' => 'Based on Last ' . $period,
					'icon' => 'activity',
					'bg_color' => 'bg-cyan-100 dark:bg-cyan-900/20',
					'icon_color' => 'text-cyan-600 dark:text-cyan-400'
				),
				array(
					'label' => 'Conversation Count',
					'value' => floor( 27 * $multiplier ),
					'change' => '385.71% Conversation Rate',
					'icon' => 'message-circle',
					'bg_color' => 'bg-orange-100 dark:bg-orange-900/20',
					'icon_color' => 'text-orange-600 dark:text-orange-400'
				),
				array(
					'label' => 'Click Link',
					'value' => '4.2%',
					'change' => '18.5% from Last Day',
					'icon' => 'mouse-pointer',
					'bg_color' => 'bg-emerald-100 dark:bg-emerald-900/20',
					'icon_color' => 'text-emerald-600 dark:text-emerald-400'
				)
			),
			'overall' => array(
				'reach' => floor( 1540 * $multiplier ),
				'likes' => floor( 20 * $multiplier ),
				'comments' => floor( 5 * $multiplier ),
				'shares' => floor( 2 * $multiplier )
			),
			'platforms' => array(
				array('name' => 'Instagram', 'percentage' => 45),
				array('name' => 'Facebook', 'percentage' => 30),
				array('name' => 'Twitter', 'percentage' => 15),
				array('name' => 'LinkedIn', 'percentage' => 10),
			)
		);
	}

	/**
	 * Get top performing posts.
	 */
	public function get_top_posts() {
		global $wpdb;
		$table = $wpdb->prefix . 'woo_autopublix_posts';
		
		$results = $wpdb->get_results( "SELECT * FROM $table ORDER BY created_at DESC LIMIT 3", ARRAY_A );
		
		$formatted = array();
		foreach ( $results as $post ) {
			$formatted[] = array(
				'content' => mb_strimwidth( strip_tags( $post['content'] ), 0, 200, "..." ),
				'likes' => rand( 1, 10 ) . ' Likes',
				'comments' => rand( 5, 20 ) . ' Comments',
				'engagement' => ( rand( 100, 500 ) / 10 ) . '% Engagement Rate'
			);
		}

		return $formatted;
	}

	/**
	 * Get top performing posts (alias for get_top_posts).
	 */
	public function get_top_performing_posts() {
		return $this->get_top_posts();
	}

	/**
	 * Get overall engagement rate.
	 */
	public function get_overall_engagement_rate() {
		return '414.29';
	}

	/**
	 * Get active platforms count.
	 */
	public function get_active_platforms_count() {
		return 3;
	}
}
