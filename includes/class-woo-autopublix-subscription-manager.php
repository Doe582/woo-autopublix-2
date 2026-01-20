<?php

/**
 * The manager for Subscription-related functionality.
 *
 * @since      1.0.0
 * @package    Woo_Autopublix
 * @subpackage Woo_Autopublix/includes
 */

class Woo_Autopublix_Subscription_Manager {

	/**
	 * Get available plans.
	 *
	 * @return array Plans data.
	 */
	public function get_plans() {
		return array(
			array(
				'id' => 'monthly',
				'name' => 'Monthly Plan',
				'price' => 1900, // In cents
				'currency' => 'USD',
				'type' => 'monthly',
				'features' => array( 'Unlimited Posts', 'AI Assistant', 'Social Connection', 'Stats' )
			),
			array(
				'id' => 'annual',
				'name' => 'Annual Plan',
				'price' => 19000,
				'currency' => 'USD',
				'type' => 'annual',
				'features' => array( 'Everything in Monthly', '2 Months Free', 'Priority Support' )
			)
		);
	}

	/**
	 * Get available plans (alias for get_plans).
	 */
	public function get_available_plans() {
		$plans = $this->get_plans();
		// Add features and pricing for premium UI
		$plans[0]['name'] = 'Monthly';
		$plans[0]['id'] = 'starter';
		$plans[0]['price'] = 29;
		$plans[0]['features'] = ['Unlimited Posts', 'Basic Analytics', '3 Social Groups'];
		
		$plans[1]['name'] = 'Pro';
		$plans[1]['id'] = 'pro';
		$plans[1]['price'] = 49;
		$plans[1]['features'] = ['Everything in Starter', 'AI Optimization', 'Priority Support', 'Advanced Analytics'];

		return $plans;
	}

	/**
	 * Get current subscription for a user.
	 *
	 * @param int $user_id User ID.
	 * @return array|null Subscription data.
	 */
	public function get_user_subscription( $user_id ) {
		// Mocked for now, in a real hook this would check user meta or a subscription table
		$sub = get_user_meta( $user_id, '_woo_autopublix_subscription', true );
		
		if ( ! $sub ) {
			return array(
				'status' => 'inactive',
				'plan_name' => 'Free',
				'plan_type' => 'free',
				'amount' => 0,
				'expiry_date' => 'N/A',
				'currentPeriodStart' => null,
				'currentPeriodEnd' => null,
				'paymentMethod' => 'none'
			);
		}

		return $sub;
	}

	/**
	 * Get payment history for a user.
	 *
	 * @param int $user_id User ID.
	 * @return array Payments list.
	 */
	public function get_payment_history( $user_id ) {
		// Mocked history
		return array(
			array(
				'id' => 'pay_12345',
				'amount' => 1900,
				'currency' => 'USD',
				'status' => 'success',
				'date' => date( 'Y-m-d H:i:s', strtotime( '-1 month' ) ),
				'method' => 'card'
			),
			array(
				'id' => 'pay_67890',
				'amount' => 1900,
				'currency' => 'USD',
				'status' => 'success',
				'date' => date( 'Y-m-d H:i:s', strtotime( '-2 months' ) ),
				'method' => 'card'
			)
		);
	}
}
