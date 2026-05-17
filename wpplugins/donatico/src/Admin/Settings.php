<?php
/**
 * Settings page — registration and rendering.
 *
 * @package Donatico\Admin
 */

declare(strict_types=1);

namespace Donatico\Admin;

use Donatico\Models\Donation;

/**
 * Handles the Donatico Settings admin page.
 *
 * Uses the WordPress Settings API with three independent option groups,
 * one per tab: Stripe, Form, Notifications.
 */
class Settings {

	/** Settings page slug. */
	const PAGE_SLUG = 'donatico-settings';

	/** Available tabs and their option groups. */
	const TABS = array(
		'stripe'        => 'donatico_stripe',
		'form'          => 'donatico_form',
		'notifications' => 'donatico_notifications',
	);

	// -------------------------------------------------------------------------
	// Registration (hooked to admin_init)
	// -------------------------------------------------------------------------

	/**
	 * Register all settings, sections, and fields via the WP Settings API.
	 * Hooked to admin_init.
	 *
	 * @return void
	 */
	public function registerSettings(): void {
		$this->registerStripeSettings();
		$this->registerFormSettings();
		$this->registerNotificationSettings();
	}

	/** @return void */
	private function registerStripeSettings(): void {
		$group = 'donatico_stripe';

		register_setting( $group, 'donatico_stripe_test_mode', array( 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		register_setting( $group, 'donatico_stripe_test_publishable_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'donatico_stripe_test_secret_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'donatico_stripe_live_publishable_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'donatico_stripe_live_secret_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'donatico_stripe_webhook_secret', array( 'sanitize_callback' => 'sanitize_text_field' ) );

		add_settings_section( 'donatico_stripe_mode', __( 'Mode', 'donatico' ), '__return_false', 'donatico-stripe' );
		add_settings_section( 'donatico_stripe_test_keys', __( 'Test Keys', 'donatico' ), array( $this, 'renderTestKeysSectionDesc' ), 'donatico-stripe' );
		add_settings_section( 'donatico_stripe_live_keys', __( 'Live Keys', 'donatico' ), array( $this, 'renderLiveKeysSectionDesc' ), 'donatico-stripe' );
		add_settings_section( 'donatico_stripe_webhook', __( 'Webhook', 'donatico' ), '__return_false', 'donatico-stripe' );

		add_settings_field( 'donatico_stripe_test_mode', __( 'Test Mode', 'donatico' ), array( $this, 'fieldTestMode' ), 'donatico-stripe', 'donatico_stripe_mode' );
		add_settings_field( 'donatico_stripe_test_publishable_key', __( 'Publishable Key', 'donatico' ), array( $this, 'fieldTestPk' ), 'donatico-stripe', 'donatico_stripe_test_keys' );
		add_settings_field( 'donatico_stripe_test_secret_key', __( 'Secret Key', 'donatico' ), array( $this, 'fieldTestSk' ), 'donatico-stripe', 'donatico_stripe_test_keys' );
		add_settings_field( 'donatico_stripe_live_publishable_key', __( 'Publishable Key', 'donatico' ), array( $this, 'fieldLivePk' ), 'donatico-stripe', 'donatico_stripe_live_keys' );
		add_settings_field( 'donatico_stripe_live_secret_key', __( 'Secret Key', 'donatico' ), array( $this, 'fieldLiveSk' ), 'donatico-stripe', 'donatico_stripe_live_keys' );
		add_settings_field( 'donatico_stripe_webhook_secret', __( 'Webhook Secret', 'donatico' ), array( $this, 'fieldWebhookSecret' ), 'donatico-stripe', 'donatico_stripe_webhook' );
		add_settings_field( 'donatico_stripe_test_connection', __( 'Test Connection', 'donatico' ), array( $this, 'fieldTestConnection' ), 'donatico-stripe', 'donatico_stripe_mode' );
	}

	/** @return void */
	private function registerFormSettings(): void {
		$group = 'donatico_form';

		register_setting( $group, 'donatico_currency', array( 'sanitize_callback' => array( $this, 'sanitizeCurrency' ) ) );
		register_setting( $group, 'donatico_preset_amounts', array( 'sanitize_callback' => array( $this, 'sanitizePresetAmounts' ) ) );
		register_setting( $group, 'donatico_form_layout', array( 'sanitize_callback' => array( $this, 'sanitizeLayout' ) ) );
		register_setting( $group, 'donatico_goal_amount', array( 'sanitize_callback' => 'absint' ) );

		add_settings_section( 'donatico_form_main', '', '__return_false', 'donatico-form' );

		add_settings_field( 'donatico_currency', __( 'Currency', 'donatico' ), array( $this, 'fieldCurrency' ), 'donatico-form', 'donatico_form_main' );
		add_settings_field( 'donatico_preset_amounts', __( 'Preset Amounts', 'donatico' ), array( $this, 'fieldPresetAmounts' ), 'donatico-form', 'donatico_form_main' );
		add_settings_field( 'donatico_form_layout', __( 'Form Layout', 'donatico' ), array( $this, 'fieldLayout' ), 'donatico-form', 'donatico_form_main' );
		add_settings_field( 'donatico_goal_amount', __( 'Goal Amount', 'donatico' ), array( $this, 'fieldGoalAmount' ), 'donatico-form', 'donatico_form_main' );
	}

	/** @return void */
	private function registerNotificationSettings(): void {
		$group = 'donatico_notifications';

		register_setting( $group, 'donatico_notify_admin', array( 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		register_setting( $group, 'donatico_admin_email', array( 'sanitize_callback' => 'sanitize_email' ) );
		register_setting( $group, 'donatico_notify_donor', array( 'sanitize_callback' => 'rest_sanitize_boolean' ) );

		add_settings_section( 'donatico_notifications_main', '', '__return_false', 'donatico-notifications' );

		add_settings_field( 'donatico_notify_admin', __( 'Notify Admin', 'donatico' ), array( $this, 'fieldNotifyAdmin' ), 'donatico-notifications', 'donatico_notifications_main' );
		add_settings_field( 'donatico_admin_email', __( 'Admin Email', 'donatico' ), array( $this, 'fieldAdminEmail' ), 'donatico-notifications', 'donatico_notifications_main' );
		add_settings_field( 'donatico_notify_donor', __( 'Notify Donor', 'donatico' ), array( $this, 'fieldNotifyDonor' ), 'donatico-notifications', 'donatico_notifications_main' );
	}

	// -------------------------------------------------------------------------
	// Field renderers
	// -------------------------------------------------------------------------

	/** @return void */
	public function renderTestKeysSectionDesc(): void {
		echo '<p class="description">' . esc_html__( 'Used when Test Mode is enabled. Get these from your Stripe Dashboard → Developers → API Keys.', 'donatico' ) . '</p>';
	}

	/** @return void */
	public function renderLiveKeysSectionDesc(): void {
		echo '<p class="description">' . esc_html__( 'Used in production. Keep your Secret Key private — never expose it publicly.', 'donatico' ) . '</p>';
	}

	/** @return void */
	public function fieldTestMode(): void {
		$value = (bool) get_option( 'donatico_stripe_test_mode', true );
		printf(
			'<label><input type="checkbox" name="donatico_stripe_test_mode" value="1" %s> %s</label>',
			checked( $value, true, false ),
			esc_html__( 'Enable test mode (uses test API keys)', 'donatico' )
		);
	}

	/** @return void */
	public function fieldTestPk(): void {
		$this->renderKeyField( 'donatico_stripe_test_publishable_key', 'pk_test_…' );
	}

	/** @return void */
	public function fieldTestSk(): void {
		$this->renderKeyField( 'donatico_stripe_test_secret_key', 'sk_test_…', true );
	}

	/** @return void */
	public function fieldLivePk(): void {
		$this->renderKeyField( 'donatico_stripe_live_publishable_key', 'pk_live_…' );
	}

	/** @return void */
	public function fieldLiveSk(): void {
		$this->renderKeyField( 'donatico_stripe_live_secret_key', 'sk_live_…', true );
	}

	/** @return void */
	public function fieldWebhookSecret(): void {
		$webhook_url = rest_url( 'donatico/v1/webhook' );

		// Webhook URL display (read-only, copy button).
		printf(
			'<p class="description donatico-setting-label">%s</p>
			<div class="donatico-webhook-url-row">
				<input type="text" readonly class="regular-text donatico-webhook-url-field" value="%s">
				<button type="button" class="button donatico-copy-webhook-url" data-clipboard-text="%s">%s</button>
			</div>
			<p class="description">%s</p>',
			esc_html__( 'Webhook endpoint URL (add this in Stripe Dashboard → Developers → Webhooks):', 'donatico' ),
			esc_attr( $webhook_url ),
			esc_attr( $webhook_url ),
			esc_html__( 'Copy', 'donatico' ),
			esc_html__( 'Subscribe to: checkout.session.completed, checkout.session.expired, payment_intent.payment_failed, charge.refunded', 'donatico' )
		);

		echo '<br>';

		// Signing secret.
		$this->renderKeyField( 'donatico_stripe_webhook_secret', 'whsec_…', true );
		echo '<p class="description">' . esc_html__( 'Found in the webhook endpoint details in your Stripe Dashboard.', 'donatico' ) . '</p>';
	}

	/**
	 * Render a "Test Connection" button used on the Stripe settings section.
	 * The button is wired up in admin.js via the donatico_test_stripe_connection AJAX action.
	 *
	 * @return void
	 */
	public function fieldTestConnection(): void {
		printf(
			'<button type="button" id="donatico-test-connection" class="button button-secondary">%s</button>
			 <span id="donatico-connection-result" style="margin-left:10px;font-weight:600"></span>',
			esc_html__( 'Test Connection', 'donatico' )
		);
		echo '<p class="description">' . esc_html__( 'Verifies the active secret key can reach the Stripe API.', 'donatico' ) . '</p>';
	}

	// -------------------------------------------------------------------------
	// AJAX: Test Stripe connection
	// -------------------------------------------------------------------------

	/**
	 * Handle the "Test Connection" AJAX request from the Settings page.
	 * Hooked to wp_ajax_donatico_test_stripe_connection.
	 *
	 * @return void
	 */
	public function ajaxTestConnection(): void {
		check_ajax_referer( 'donatico_admin', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'donatico' ) ), 403 );
		}

		try {
			$stripe  = new \Donatico\Stripe\StripeClient();
			// balance->retrieve() is a cheap call that confirms the key is valid.
			$balance = $stripe->getClient()->balance->retrieve();

			wp_send_json_success(
				array(
					/* translators: 'Test' or 'Live' */
					'message' => sprintf(
						__( 'Connected! Mode: %s', 'donatico' ),
						$stripe->isTestMode() ? __( 'Test', 'donatico' ) : __( 'Live', 'donatico' )
					),
				)
			);

		} catch ( \Donatico\Exceptions\StripeException $e ) {
			wp_send_json_error( array( 'message' => $e->getMessage() ) );

		} catch ( \Stripe\Exception\AuthenticationException $e ) {
			wp_send_json_error( array( 'message' => __( 'Invalid API key. Please check your Stripe credentials.', 'donatico' ) ) );

		} catch ( \Exception $e ) {
			wp_send_json_error( array( 'message' => $e->getMessage() ) );
		}
	}

	/** @return void */
	public function fieldCurrency(): void {
		$current = get_option( 'donatico_currency', 'USD' );
		echo '<select name="donatico_currency">';
		foreach ( Donation::SUPPORTED_CURRENCIES as $code ) {
			printf(
				'<option value="%s" %s>%s</option>',
				esc_attr( $code ),
				selected( $current, $code, false ),
				esc_html( $code )
			);
		}
		echo '</select>';
	}

	/** @return void */
	public function fieldPresetAmounts(): void {
		$amounts = get_option( 'donatico_preset_amounts', array( 5, 10, 25, 50, 100 ) );
		if ( is_array( $amounts ) ) {
			$amounts = implode( ', ', $amounts );
		}
		printf(
			'<input type="text" name="donatico_preset_amounts" value="%s" class="regular-text">
			<p class="description">%s</p>',
			esc_attr( $amounts ),
			esc_html__( 'Comma-separated amounts in the major currency unit, e.g. 5, 10, 25, 50, 100', 'donatico' )
		);
	}

	/** @return void */
	public function fieldLayout(): void {
		$current = get_option( 'donatico_form_layout', 'stacked' );
		$layouts = array(
			'inline'  => __( 'Inline', 'donatico' ),
			'stacked' => __( 'Stacked', 'donatico' ),
			'card'    => __( 'Card', 'donatico' ),
		);
		foreach ( $layouts as $value => $label ) {
			printf(
				'<label style="margin-right:16px"><input type="radio" name="donatico_form_layout" value="%s" %s> %s</label>',
				esc_attr( $value ),
				checked( $current, $value, false ),
				esc_html( $label )
			);
		}
	}

	/** @return void */
	public function fieldGoalAmount(): void {
		$value = (int) get_option( 'donatico_goal_amount', 0 );
		printf(
			'<input type="number" name="donatico_goal_amount" value="%d" min="0" step="1" class="small-text">
			<p class="description">%s</p>',
			$value,
			esc_html__( 'Target amount in the major currency unit. Set to 0 to hide the progress bar.', 'donatico' )
		);
	}

	/** @return void */
	public function fieldNotifyAdmin(): void {
		$value = (bool) get_option( 'donatico_notify_admin', true );
		printf(
			'<label><input type="checkbox" name="donatico_notify_admin" value="1" %s> %s</label>',
			checked( $value, true, false ),
			esc_html__( 'Send an email to the admin when a donation is completed', 'donatico' )
		);
	}

	/** @return void */
	public function fieldAdminEmail(): void {
		$value = sanitize_email( (string) get_option( 'donatico_admin_email', get_option( 'admin_email' ) ) );
		printf(
			'<input type="email" name="donatico_admin_email" value="%s" class="regular-text">',
			esc_attr( $value )
		);
	}

	/** @return void */
	public function fieldNotifyDonor(): void {
		$value = (bool) get_option( 'donatico_notify_donor', true );
		printf(
			'<label><input type="checkbox" name="donatico_notify_donor" value="1" %s> %s</label>',
			checked( $value, true, false ),
			esc_html__( 'Send a thank-you email to the donor after a successful donation', 'donatico' )
		);
	}

	// -------------------------------------------------------------------------
	// Sanitize callbacks
	// -------------------------------------------------------------------------

	/**
	 * @param mixed $value
	 * @return string
	 */
	public function sanitizeCurrency( $value ): string {
		$upper = strtoupper( sanitize_text_field( (string) $value ) );
		return in_array( $upper, Donation::SUPPORTED_CURRENCIES, true ) ? $upper : 'USD';
	}

	/**
	 * @param mixed $value Comma-separated string or array.
	 * @return int[]
	 */
	public function sanitizePresetAmounts( $value ): array {
		if ( is_array( $value ) ) {
			$parts = $value;
		} else {
			$parts = explode( ',', (string) $value );
		}

		$amounts = array();
		foreach ( $parts as $part ) {
			$int = absint( trim( (string) $part ) );
			if ( $int > 0 ) {
				$amounts[] = $int;
			}
		}

		return $amounts ?: array( 5, 10, 25, 50, 100 );
	}

	/**
	 * @param mixed $value
	 * @return string
	 */
	public function sanitizeLayout( $value ): string {
		$allowed = array( 'inline', 'stacked', 'card' );
		$clean   = sanitize_text_field( (string) $value );
		return in_array( $clean, $allowed, true ) ? $clean : 'stacked';
	}

	// -------------------------------------------------------------------------
	// Page render
	// -------------------------------------------------------------------------

	/**
	 * Render the settings page.
	 * Callback registered via add_submenu_page().
	 *
	 * @return void
	 */
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'donatico' ) );
		}

		$current_tab   = $this->getCurrentTab();
		$option_group  = self::TABS[ $current_tab ];
		$settings_page = 'donatico-' . $current_tab;
		$tabs          = array(
			'stripe'        => __( 'Stripe', 'donatico' ),
			'form'          => __( 'Form', 'donatico' ),
			'notifications' => __( 'Notifications', 'donatico' ),
		);

		include DONATICO_PLUGIN_DIR . 'templates/admin/settings.php';
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * Return the validated current settings tab name.
	 *
	 * @return string
	 */
	private function getCurrentTab(): string {
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'stripe'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return array_key_exists( $tab, self::TABS ) ? $tab : 'stripe';
	}

	/**
	 * Render a text/password input for an API key option.
	 *
	 * @param string $option_name
	 * @param string $placeholder
	 * @param bool   $is_secret   Renders as password field when true.
	 * @return void
	 */
	private function renderKeyField( string $option_name, string $placeholder, bool $is_secret = false ): void {
		$value = get_option( $option_name, '' );
		$type  = $is_secret ? 'password' : 'text';
		printf(
			'<input type="%s" name="%s" value="%s" placeholder="%s" class="regular-text donatico-key-field" autocomplete="off">',
			esc_attr( $type ),
			esc_attr( $option_name ),
			esc_attr( (string) $value ),
			esc_attr( $placeholder )
		);
	}
}
