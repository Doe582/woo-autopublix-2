<?php

/**
 * The manager for Settings-related functionality.
 *
 * @since      1.0.0
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Settings_Manager {

	/**
	 * Get settings for a user.
	 *
	 * @param int $user_id User ID.
	 * @return array Settings data.
	 */
	public function get_user_settings( $user_id ) {
		$user_data = get_userdata( $user_id );
		
		$profile = array(
			'firstname' => get_user_meta( $user_id, 'first_name', true ) ?: $user_data->display_name,
			'lastname'  => get_user_meta( $user_id, 'last_name', true ),
			'email'     => $user_data->user_email,
			'bio'       => get_user_meta( $user_id, 'description', true ),
			'image'     => get_avatar_url( $user_id ),
		);

		$business = get_user_meta( $user_id, '_woo_autopublix_business_info', true ) ?: array(
			'website' => '',
			'phone'   => '',
			'address' => '',
		);

		$connections = get_user_meta( $user_id, '_woo_autopublix_connections', true ) ?: array(
			'instagram' => array( 'connected' => false ),
			'facebook'  => array( 'connected' => false ),
			'twitter'   => array( 'connected' => false ),
			'linkedin'  => array( 'connected' => false ),
		);

		$store_connections = get_user_meta( $user_id, '_woo_autopublix_store_connections', true ) ?: array(
			'woocommerce' => array( 'connected' => false ),
			'shopify'     => array( 'connected' => false ),
			'amazon'      => array( 'connected' => false ),
		);

		return array(
			'profile'           => $profile,
			'business'          => $business,
			'connections'       => $connections,
			'store_connections' => $store_connections,
			'timezone'          => get_option( 'timezone_string' ) ?: 'UTC',
		);
	}

	/**
	 * Update user profile.
	 */
	public function update_profile( $user_id, $data ) {
		if ( isset( $data['firstname'] ) ) {
			update_user_meta( $user_id, 'first_name', sanitize_text_field( $data['firstname'] ) );
		}
		if ( isset( $data['lastname'] ) ) {
			update_user_meta( $user_id, 'last_name', sanitize_text_field( $data['lastname'] ) );
		}
		if ( isset( $data['bio'] ) ) {
			update_user_meta( $user_id, 'description', sanitize_textarea_field( $data['bio'] ) );
		}
		return true;
	}

	/**
	 * Update business info.
	 */
	public function update_business_info( $user_id, $data ) {
		$business = array(
			'website' => sanitize_text_field( $data['website'] ?? '' ),
			'phone'   => sanitize_text_field( $data['phone'] ?? '' ),
			'address' => sanitize_textarea_field( $data['address'] ?? '' ),
		);
		update_user_meta( $user_id, '_woo_autopublix_business_info', $business );
		return true;
	}

	/**
	 * Get profile settings.
	 */
	public function get_profile_settings( $user_id ) {
		$settings = $this->get_user_settings( $user_id );
		$profile = $settings['profile'];
		// Map for template expectations
		return [
			'name' => $profile['firstname'] . ' ' . $profile['lastname'],
			'email' => $profile['email']
		];
	}

	/**
	 * Get business info.
	 */
	public function get_business_info( $user_id ) {
		$settings = $this->get_user_settings( $user_id );
		return $settings['business'] ?: ['business_name' => ''];
	}

	/**
	 * Get social connections.
	 */
	public function get_social_connections( $user_id ) {
		$settings = $this->get_user_settings( $user_id );
		return $settings['connections'];
	}

	/**
	 * Update timezone.
	 */
	public function update_timezone( $user_id, $data ) {
		if ( isset( $data['timezone'] ) ) {
			update_option( 'timezone_string', sanitize_text_field( $data['timezone'] ) );
		}
		return true;
	}
}
