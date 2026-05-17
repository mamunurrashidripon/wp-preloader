<?php
/**
 * Frontend template: Thank-you / cancellation page.
 *
 * Variables provided by ThankYouPage::renderPage():
 *   @var string         $action          'success' or 'cancel'.
 *   @var Donation|null  $donation        Donation object, or null if not found.
 *   @var string         $currency        ISO currency code.
 *   @var string         $currency_symbol Currency symbol.
 *
 * @package Donatico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_success = $action === 'success';
?>

<div class="donatico-return-page">
	<div class="donatico-return-card">

		<?php if ( $is_success ) : ?>

			<?php /* ---- Success icon ---- */ ?>
			<div class="donatico-return-icon donatico-return-icon--success" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="48" height="48">
					<circle cx="12" cy="12" r="10"/>
					<polyline points="9 12 11.5 14.5 15.5 10"/>
				</svg>
			</div>

			<h1 class="donatico-return-title"><?php esc_html_e( 'Thank you!', 'donatico' ); ?></h1>

			<?php if ( $donation ) : ?>
				<p class="donatico-return-message">
					<?php
					printf(
						/* translators: 1: formatted amount with symbol */
						esc_html__( 'Your donation of %1$s has been received. You\'ll get a confirmation email shortly.', 'donatico' ),
						'<strong>' . esc_html( $currency_symbol . $donation->getFormattedAmount() . ' ' . $donation->getCurrency() ) . '</strong>'
					);
					?>
				</p>

				<?php if ( ! $donation->isAnonymous() ) : ?>
				<p class="donatico-return-meta">
					<?php
					printf(
						/* translators: %s: donor name */
						esc_html__( 'We\'ve noted your name as %s.', 'donatico' ),
						'<strong>' . esc_html( $donation->getDonorName() ) . '</strong>'
					);
					?>
				</p>
				<?php endif; ?>

				<?php if ( $donation->getMessage() ) : ?>
				<blockquote class="donatico-return-quote">
					<?php echo esc_html( $donation->getMessage() ); ?>
				</blockquote>
				<?php endif; ?>

			<?php else : ?>
				<p class="donatico-return-message">
					<?php esc_html_e( 'Your donation has been received. You\'ll get a confirmation email shortly.', 'donatico' ); ?>
				</p>
			<?php endif; ?>

			<div class="donatico-return-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="donatico-btn donatico-btn--primary">
					<?php esc_html_e( 'Return to Homepage', 'donatico' ); ?>
				</a>
			</div>

		<?php else : ?>

			<?php /* ---- Cancel icon ---- */ ?>
			<div class="donatico-return-icon donatico-return-icon--cancel" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="48" height="48">
					<circle cx="12" cy="12" r="10"/>
					<line x1="15" y1="9" x2="9" y2="15"/>
					<line x1="9" y1="9" x2="15" y2="15"/>
				</svg>
			</div>

			<h1 class="donatico-return-title"><?php esc_html_e( 'Donation cancelled', 'donatico' ); ?></h1>
			<p class="donatico-return-message">
				<?php esc_html_e( 'Your donation was not completed. No charge was made.', 'donatico' ); ?>
			</p>

			<div class="donatico-return-actions">
				<a href="<?php echo esc_url( wp_get_referer() ?: home_url( '/' ) ); ?>"
				   class="donatico-btn donatico-btn--primary">
					<?php esc_html_e( 'Try Again', 'donatico' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
				   class="donatico-btn donatico-btn--secondary">
					<?php esc_html_e( 'Homepage', 'donatico' ); ?>
				</a>
			</div>

		<?php endif; ?>

		<p class="donatico-return-powered">
			<svg class="donatico-lock-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" width="12" height="12">
				<path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
			</svg>
			<?php esc_html_e( 'Powered by Stripe', 'donatico' ); ?>
		</p>

	</div><!-- .donatico-return-card -->
</div><!-- .donatico-return-page -->

<style>
.donatico-return-page {
	align-items: center;
	display: flex;
	justify-content: center;
	min-height: 60vh;
	padding: 2rem 1rem;
}
.donatico-return-card {
	background: #fff;
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	box-shadow: 0 10px 25px -5px rgba(0,0,0,.08);
	max-width: 520px;
	padding: 3rem 2.5rem;
	text-align: center;
	width: 100%;
}
.donatico-return-icon {
	border-radius: 50%;
	display: inline-flex;
	margin-bottom: 1.25rem;
	padding: .875rem;
}
.donatico-return-icon--success { background: #ecfdf5; color: #059669; }
.donatico-return-icon--cancel  { background: #fef2f2; color: #dc2626; }
.donatico-return-title {
	font-size: 1.75rem;
	font-weight: 700;
	margin: 0 0 .75rem;
}
.donatico-return-message {
	color: #4b5563;
	font-size: 1.05rem;
	line-height: 1.6;
	margin: 0 0 .75rem;
}
.donatico-return-meta {
	color: #6b7280;
	font-size: .9rem;
	margin: 0 0 .75rem;
}
.donatico-return-quote {
	background: #f8fafc;
	border-left: 3px solid #10b981;
	border-radius: 0 4px 4px 0;
	color: #374151;
	font-style: italic;
	margin: 1rem 0;
	padding: .75rem 1rem;
	text-align: left;
}
.donatico-return-actions {
	display: flex;
	flex-wrap: wrap;
	gap: .75rem;
	justify-content: center;
	margin-top: 1.5rem;
}
.donatico-btn {
	border-radius: 8px;
	display: inline-block;
	font-size: .95rem;
	font-weight: 600;
	padding: .7rem 1.5rem;
	text-decoration: none;
	transition: background .15s, transform .15s;
}
.donatico-btn--primary { background: #10b981; color: #fff; }
.donatico-btn--primary:hover { background: #059669; color: #fff; transform: translateY(-1px); }
.donatico-btn--secondary { background: #f1f5f9; color: #374151; }
.donatico-btn--secondary:hover { background: #e2e8f0; }
.donatico-return-powered {
	align-items: center;
	color: #9ca3af;
	display: flex;
	font-size: .78rem;
	gap: .3rem;
	justify-content: center;
	margin-top: 2rem;
}
</style>
