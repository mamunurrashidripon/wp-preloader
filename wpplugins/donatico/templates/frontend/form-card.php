<?php
/**
 * Frontend template: Card donation form.
 * Boxed card with drop shadow — two-column on desktop, single-column on mobile.
 * Left column: amount selection. Right column: donor info + submit.
 *
 * Same variable contract as form-stacked.php.
 *
 * @package Donatico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="donatico-form donatico-form--card"
	 id="<?php echo esc_attr( $form_id ); ?>"
	 data-form-id="<?php echo esc_attr( $form_id ); ?>"
	 data-currency="<?php echo esc_attr( $currency ); ?>"
	 data-currency-symbol="<?php echo esc_attr( $currency_symbol ); ?>">

	<?php /* ---- Card header ---- */ ?>
	<?php if ( $title || $description ) : ?>
	<div class="donatico-card-header">
		<?php if ( $title ) : ?>
			<h2 class="donatico-form-title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( $description ) : ?>
			<p class="donatico-form-description"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<?php if ( $goal > 0 ) : ?>
	<div class="donatico-goal-progress donatico-goal-progress--card">
		<div class="donatico-progress-track"
			 role="progressbar"
			 aria-valuenow="<?php echo esc_attr( (string) $progress ); ?>"
			 aria-valuemin="0"
			 aria-valuemax="100">
			<div class="donatico-progress-fill" style="transform:scaleX(<?php echo esc_attr( number_format( $progress / 100, 4 ) ); ?>)"></div>
		</div>
		<p class="donatico-goal-meta">
			<?php
			printf(
				/* translators: 1: raised, 2: goal, 3: percent */
				esc_html__( '%1$s raised of %2$s · %3$s%%', 'donatico' ),
				'<strong>' . esc_html( $currency_symbol . number_format( $total_raised / 100, 2 ) ) . '</strong>',
				'<strong>' . esc_html( $currency_symbol . number_format( $goal, 2 ) ) . '</strong>',
				esc_html( (string) $progress )
			);
			?>
		</p>
	</div>
	<?php endif; ?>

	<form class="donatico-form-element"
		  id="<?php echo esc_attr( $form_id . '-form' ); ?>"
		  novalidate
		  aria-label="<?php esc_attr_e( 'Donation form', 'donatico' ); ?>">

		<div class="donatico-card-grid">

			<?php /* ---- Left column: amounts ---- */ ?>
			<div class="donatico-card-col donatico-card-col--amounts">
				<p class="donatico-field-label" id="<?php echo esc_attr( $form_id . '-amount-label' ); ?>">
					<?php esc_html_e( 'Choose your gift', 'donatico' ); ?>
				</p>
				<div class="donatico-amount-grid"
					 role="group"
					 aria-labelledby="<?php echo esc_attr( $form_id . '-amount-label' ); ?>">
					<?php foreach ( $amounts as $preset ) : ?>
					<button type="button"
							class="donatico-amount-btn"
							data-amount="<?php echo esc_attr( (string) $preset ); ?>"
							aria-pressed="false">
						<span class="donatico-amount-symbol"><?php echo esc_html( $currency_symbol ); ?></span>
						<span class="donatico-amount-value"><?php echo esc_html( (string) $preset ); ?></span>
					</button>
					<?php endforeach; ?>
					<button type="button"
							class="donatico-amount-btn donatico-amount-btn--custom"
							aria-pressed="false">
						<?php esc_html_e( 'Custom', 'donatico' ); ?>
					</button>
				</div>

				<div class="donatico-custom-amount-wrap" hidden>
					<label for="<?php echo esc_attr( $form_id . '-custom' ); ?>" class="donatico-field-label">
						<?php esc_html_e( 'Enter your amount', 'donatico' ); ?>
					</label>
					<div class="donatico-currency-input-wrap">
						<span class="donatico-currency-symbol" aria-hidden="true"><?php echo esc_html( $currency_symbol ); ?></span>
						<input type="number"
							   id="<?php echo esc_attr( $form_id . '-custom' ); ?>"
							   class="donatico-input donatico-custom-input"
							   min="1"
							   step="0.01"
							   placeholder="0.00"
							   aria-label="<?php esc_attr_e( 'Custom donation amount', 'donatico' ); ?>">
					</div>
				</div>
			</div>

			<?php /* ---- Right column: donor info + submit ---- */ ?>
			<div class="donatico-card-col donatico-card-col--info">

				<div class="donatico-field">
					<label for="<?php echo esc_attr( $form_id . '-name' ); ?>" class="donatico-field-label">
						<?php esc_html_e( 'Full Name', 'donatico' ); ?>
						<span class="donatico-required" aria-hidden="true">*</span>
					</label>
					<input type="text"
						   id="<?php echo esc_attr( $form_id . '-name' ); ?>"
						   class="donatico-input donatico-input-name"
						   required
						   aria-required="true"
						   autocomplete="name"
						   placeholder="<?php esc_attr_e( 'Your full name', 'donatico' ); ?>">
				</div>

				<div class="donatico-field">
					<label for="<?php echo esc_attr( $form_id . '-email' ); ?>" class="donatico-field-label">
						<?php esc_html_e( 'Email Address', 'donatico' ); ?>
						<span class="donatico-required" aria-hidden="true">*</span>
					</label>
					<input type="email"
						   id="<?php echo esc_attr( $form_id . '-email' ); ?>"
						   class="donatico-input donatico-input-email"
						   required
						   aria-required="true"
						   autocomplete="email"
						   placeholder="<?php esc_attr_e( 'you@example.com', 'donatico' ); ?>">
				</div>

				<?php if ( $show_message ) : ?>
				<div class="donatico-field">
					<label for="<?php echo esc_attr( $form_id . '-message' ); ?>" class="donatico-field-label">
						<?php esc_html_e( 'Message', 'donatico' ); ?>
						<span class="donatico-optional"><?php esc_html_e( '(optional)', 'donatico' ); ?></span>
					</label>
					<textarea id="<?php echo esc_attr( $form_id . '-message' ); ?>"
							  class="donatico-textarea donatico-input-message"
							  rows="3"
							  placeholder="<?php esc_attr_e( 'Share why you\'re donating…', 'donatico' ); ?>"></textarea>
				</div>
				<?php endif; ?>

				<?php if ( $allow_anonymous ) : ?>
				<div class="donatico-field donatico-field--checkbox">
					<label class="donatico-checkbox-label">
						<input type="checkbox" class="donatico-input-anonymous" value="1">
						<?php esc_html_e( 'Donate anonymously', 'donatico' ); ?>
					</label>
				</div>
				<?php endif; ?>

				<input type="hidden" class="donatico-nonce" value="<?php echo esc_attr( $nonce ); ?>">
				<input type="hidden" class="donatico-currency-field" value="<?php echo esc_attr( $currency ); ?>">

				<div class="donatico-submit-section">
					<button type="submit" class="donatico-submit-btn" disabled aria-live="polite">
						<?php echo esc_html( $button_text ); ?>
					</button>
					<p class="donatico-secure-badge">
						<svg class="donatico-lock-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" width="13" height="13">
							<path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
						</svg>
						<?php esc_html_e( 'Secure payment via Stripe', 'donatico' ); ?>
					</p>
				</div>

				<div class="donatico-form-error" hidden aria-live="assertive" role="alert"></div>

			</div><!-- .donatico-card-col--info -->
		</div><!-- .donatico-card-grid -->

	</form>
</div>
