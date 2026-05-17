<?php
/**
 * Admin template: Settings page.
 *
 * Variables provided by Settings::render():
 *   @var string                $current_tab   Active tab key (stripe|form|notifications).
 *   @var string                $option_group  WP Settings API option group for the active tab.
 *   @var string                $settings_page WP Settings API page identifier for the active tab.
 *   @var array<string, string> $tabs          Tab key => display label map.
 *
 * @package Donatico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap donatico-wrap">
	<h1><?php esc_html_e( 'Donatico Settings', 'donatico' ); ?></h1>

	<?php settings_errors( 'donatico_messages' ); ?>

	<?php /* -- Tab navigation -- */ ?>
	<nav class="nav-tab-wrapper donatico-tabs">
		<?php foreach ( $tabs as $tab_key => $tab_label ) : ?>
			<a href="<?php echo esc_url( add_query_arg( array( 'page' => 'donatico-settings', 'tab' => $tab_key ), admin_url( 'admin.php' ) ) ); ?>"
			   class="nav-tab <?php echo $current_tab === $tab_key ? 'nav-tab-active' : ''; ?>">
				<?php echo esc_html( $tab_label ); ?>
			</a>
		<?php endforeach; ?>
	</nav>

	<div class="donatico-tab-content">
		<form method="post" action="options.php">
			<?php
			settings_fields( $option_group );
			do_settings_sections( $settings_page );
			submit_button();
			?>
		</form>
	</div>
</div>
