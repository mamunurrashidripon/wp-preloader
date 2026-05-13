<?php
/**
 * Admin settings page for WP Preloader.
 *
 * @package WP_Preloader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'wpp_add_settings_page' );

/**
 * Register the plugin settings page under the Settings menu.
 *
 * @return void
 */
function wpp_add_settings_page() {
	add_options_page( __( 'WP Preloader Settings', 'wp-preloader' ), __( 'WP Preloader', 'wp-preloader' ), 'manage_options', 'wp-preloader', 'wpp_render_settings_page' );
}

add_action( 'admin_init', 'wpp_register_settings' );

/**
 * Register the plugin option group with the Settings API.
 *
 * @return void
 */
function wpp_register_settings() {
	register_setting( 'wpp_settings_group', 'wpp_settings', 'wpp_sanitize_settings' );
}

/**
 * Sanitize and validate all plugin settings on save.
 *
 * @param array $i Raw input from the settings form.
 * @return array Sanitized settings array.
 */
function wpp_sanitize_settings( $i ) {
	$spinners               = array( 'circle', 'ring', 'dots', 'bars', 'pulse', 'bounce', 'spiral', 'flip', 'clock', 'heartbeat' );
	$c                      = array();
	$c['enable']            = ! empty( $i['enable'] ) ? '1' : '0';
	$c['disable_logged_in'] = ! empty( $i['disable_logged_in'] ) ? '1' : '0';
	$c['disable_mobile']    = ! empty( $i['disable_mobile'] ) ? '1' : '0';
	$c['excluded_pages']    = sanitize_text_field( $i['excluded_pages'] ?? '' );
	$c['once_per_session']  = ! empty( $i['once_per_session'] ) ? '1' : '0';
	$c['spinner_type']      = in_array( $i['spinner_type'] ?? '', $spinners, true ) ? $i['spinner_type'] : 'circle';
	$spinner_color          = sanitize_hex_color( $i['spinner_color'] ?? '#ffffff' );
	$c['spinner_color']     = $spinner_color ? $spinner_color : '#ffffff';
	$c['bg_type']           = in_array( $i['bg_type'] ?? '', array( 'color', 'gradient' ), true ) ? $i['bg_type'] : 'color';
	$bg_color               = sanitize_hex_color( $i['bg_color'] ?? '#1a1a2e' );
	$c['bg_color']          = $bg_color ? $bg_color : '#1a1a2e';
	$bg_color2              = sanitize_hex_color( $i['bg_color2'] ?? '#16213e' );
	$c['bg_color2']         = $bg_color2 ? $bg_color2 : '#16213e';
	$c['bg_gradient_dir']   = min( 360, max( 0, intval( $i['bg_gradient_dir'] ?? 135 ) ) );
	$c['bg_opacity']        = min( 100, max( 10, intval( $i['bg_opacity'] ?? 100 ) ) );
	$c['custom_image_url']  = esc_url_raw( $i['custom_image_url'] ?? '' );
	$c['image_width']       = min( 400, max( 20, intval( $i['image_width'] ?? 80 ) ) );
	$c['show_logo']         = ! empty( $i['show_logo'] ) ? '1' : '0';
	$c['logo_url']          = esc_url_raw( $i['logo_url'] ?? '' );
	$c['logo_width']        = min( 400, max( 40, intval( $i['logo_width'] ?? 120 ) ) );
	$c['show_text']         = ! empty( $i['show_text'] ) ? '1' : '0';
	$c['loading_text']      = sanitize_text_field( $i['loading_text'] ?? 'Loading...' );
	$text_color             = sanitize_hex_color( $i['text_color'] ?? '#ffffff' );
	$c['text_color']        = $text_color ? $text_color : '#ffffff';
	$c['text_size']         = min( 48, max( 10, intval( $i['text_size'] ?? 16 ) ) );
	$c['show_progress']     = ! empty( $i['show_progress'] ) ? '1' : '0';
	$progress_color         = sanitize_hex_color( $i['progress_color'] ?? '#6366f1' );
	$c['progress_color']    = $progress_color ? $progress_color : '#6366f1';
	$c['progress_height']   = min( 10, max( 1, intval( $i['progress_height'] ?? 3 ) ) );
	$c['progress_position'] = in_array( $i['progress_position'] ?? '', array( 'top', 'bottom' ), true ) ? $i['progress_position'] : 'top';
	$c['min_display_time']  = min( 5000, max( 0, intval( $i['min_display_time'] ?? 500 ) ) );
	$c['fade_duration']     = min( 3000, max( 100, intval( $i['fade_duration'] ?? 600 ) ) );
	$c['exit_animation']    = in_array( $i['exit_animation'] ?? '', array( 'fade', 'slide-up', 'zoom-out' ), true ) ? $i['exit_animation'] : 'fade';
	return $c;
}

add_action( 'admin_enqueue_scripts', 'wpp_admin_enqueue' );

/**
 * Enqueue admin assets on the plugin settings page.
 *
 * @param string $hook The current admin page hook suffix.
 * @return void
 */
function wpp_admin_enqueue( $hook ) {
	if ( 'settings_page_wp-preloader' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_enqueue_media();
	wp_enqueue_style( 'wpp-admin', WPP_PLUGIN_URL . 'assets/css/preloader.css', array(), WPP_VERSION );
	wp_add_inline_script(
		'wp-color-picker',
		'jQuery(document).ready(function($){
        $(".wpp-color-picker").wpColorPicker({change:function(){wppP();}});
        $(".wpp-upload-btn").on("click",function(e){e.preventDefault();var t=$(this).data("target");var f=wp.media({title:"Select",button:{text:"Use"},multiple:false});f.on("select",function(){var a=f.state().get("selection").first().toJSON();$("#"+t).val(a.url);if(t==="logo_url"){$("#wpp-logo-prev").attr("src",a.url).show();}if(t==="custom_image_url"){$("#wpp-img-prev").attr("src",a.url).show();}wppP();});f.open();});
        $(".wpp-remove-btn").on("click",function(e){e.preventDefault();var t=$(this).data("target");$("#"+t).val("");if(t==="logo_url"){$("#wpp-logo-prev").hide();}if(t==="custom_image_url"){$("#wpp-img-prev").hide();}wppP();});
        $(".wpp-tab-btn").on("click",function(){$(".wpp-tab-btn").removeClass("active");$(".wpp-tab-panel").removeClass("active");$(this).addClass("active");$("#"+($(this).data("tab"))).addClass("active");});
        $("select[name=\'wpp_settings[bg_type]\']").on("change",function(){$(".wpp-bg-field").hide();$(".wpp-bg-"+$(this).val()).show();}).trigger("change");
        $("input,select").on("change input",function(){wppP();});
        wppP();
        function wppP(){
            var bt=$("select[name=\'wpp_settings[bg_type]\']").val(),c1=$("#bg_color").val()||"#1a1a2e",c2=$("#bg_color2").val()||"#16213e",dr=$("[name=\'wpp_settings[bg_gradient_dir]\']").val()||135,op=($("[name=\'wpp_settings[bg_opacity]\']").val()||100)/100,sc=$("#spinner_color").val()||"#fff",st=$("select[name=\'wpp_settings[spinner_type]\']").val(),iu=$("#custom_image_url").val(),iw=$("#image_width").val()||80,sl=$("[name=\'wpp_settings[show_logo]\']").is(":checked"),lu=$("#logo_url").val(),lw=$("[name=\'wpp_settings[logo_width]\']").val()||120,sw=$("[name=\'wpp_settings[show_text]\']").is(":checked"),tx=$("[name=\'wpp_settings[loading_text]\']").val()||"Loading...",tc=$("#text_color").val()||"#fff",sp=$("[name=\'wpp_settings[show_progress]\']").is(":checked"),pc=$("#progress_color").val()||"#6366f1";
            var pv=$("#wpp-live-preview");
            if(bt==="gradient"){pv.css("background","linear-gradient("+dr+"deg,"+c1+","+c2+")").css("opacity",op);}else{var r=parseInt(c1.slice(1,3),16),g=parseInt(c1.slice(3,5),16),b=parseInt(c1.slice(5,7),16);pv.css("background","rgba("+r+","+g+","+b+","+op+")").css("opacity","");}
            var sp2="";if(st==="dots")sp2="<span></span><span></span><span></span>";else if(st==="bars")sp2="<span></span><span></span><span></span><span></span>";else if(st==="pulse"||st==="clock")sp2="<span></span><span></span>";else sp2="<span></span>";
            var ph=sp?"<div style=\"position:absolute;top:0;left:0;right:0;height:3px;background:rgba(255,255,255,.1)\"><div style=\"width:60%;height:100%;background:"+pc+"\"></div></div>":"";
            var lh=sl&&lu?"<div style=\"margin-bottom:8px\"><img src=\""+lu+"\" style=\"width:"+lw+"px;height:auto\"></div>":"";
            var sh=iu?"<img src=\""+iu+"\" style=\"width:"+iw+"px\">":"<div class=\"wpp-spinner wpp-spinner--"+st+"\" style=\"--wpp-spinner-color:"+sc+"\">"+sp2+"</div>";
            var th=sw?"<div style=\"color:"+tc+";font-size:14px;opacity:.75;letter-spacing:.08em;margin-top:4px\">"+tx+"</div>":"";
            $("#wpp-preview-inner").html(ph+lh+sh+th);
        }
    });'
	);
}

/**
 * Render the plugin settings page HTML.
 *
 * @return void
 */
function wpp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o        = wpp_get_settings();
	$spinners = array(
		'circle'    => __( 'Circle (Rotating Arc)', 'wp-preloader' ),
		'ring'      => __( 'Ring (Dual Ring)', 'wp-preloader' ),
		'dots'      => __( 'Dots (Bouncing)', 'wp-preloader' ),
		'bars'      => __( 'Bars (Wave)', 'wp-preloader' ),
		'pulse'     => __( 'Pulse (Ripple)', 'wp-preloader' ),
		'bounce'    => __( 'Bounce Ball — New', 'wp-preloader' ),
		'spiral'    => __( 'Spiral (Double) — New', 'wp-preloader' ),
		'flip'      => __( 'Flip Card — New', 'wp-preloader' ),
		'clock'     => __( 'Clock — New', 'wp-preloader' ),
		'heartbeat' => __( 'Heartbeat — New', 'wp-preloader' ),
	);
	?>
	<div class="wrap wpp-admin-wrap">
		<h1>⚡ <?php esc_html_e( 'WP Preloader Settings', 'wp-preloader' ); ?> <span class="wpp-version">v<?php echo esc_html( WPP_VERSION ); ?></span></h1>
		<?php if ( isset( $_GET['settings-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved!', 'wp-preloader' ); ?></p></div>
		<?php endif; ?>
		<div class="wpp-admin-layout">
		<div class="wpp-admin-form">
		<form method="post" action="options.php">
			<?php settings_fields( 'wpp_settings_group' ); ?>
			<div class="wpp-tabs">
				<button type="button" class="wpp-tab-btn active" data-tab="tab-general">⚙️ <?php esc_html_e( 'General', 'wp-preloader' ); ?></button>
				<button type="button" class="wpp-tab-btn" data-tab="tab-design">🎨 <?php esc_html_e( 'Design', 'wp-preloader' ); ?></button>
				<button type="button" class="wpp-tab-btn" data-tab="tab-logo">🖼️ <?php esc_html_e( 'Logo & Text', 'wp-preloader' ); ?></button>
				<button type="button" class="wpp-tab-btn" data-tab="tab-progress">📊 <?php esc_html_e( 'Progress Bar', 'wp-preloader' ); ?></button>
				<button type="button" class="wpp-tab-btn" data-tab="tab-timing">⏱️ <?php esc_html_e( 'Timing', 'wp-preloader' ); ?></button>
			</div>

			<div id="tab-general" class="wpp-tab-panel active">
				<div class="wpp-card"><h2><?php esc_html_e( 'General', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Enable Preloader', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[enable]" value="1" <?php checked( $o['enable'], '1' ); ?>><span class="wpp-toggle-slider"></span></label></td></tr>
				<tr><th><?php esc_html_e( 'Disable for Logged-in Users', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[disable_logged_in]" value="1" <?php checked( $o['disable_logged_in'], '1' ); ?>><span class="wpp-toggle-slider"></span></label><p class="description"><?php esc_html_e( 'Admins won\'t see the preloader.', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Disable on Mobile', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[disable_mobile]" value="1" <?php checked( $o['disable_mobile'], '1' ); ?>><span class="wpp-toggle-slider"></span></label></td></tr>
				<tr><th><?php esc_html_e( 'Show Once Per Session', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[once_per_session]" value="1" <?php checked( $o['once_per_session'], '1' ); ?>><span class="wpp-toggle-slider"></span></label><p class="description"><?php esc_html_e( 'Show only once per browser session — not on every page load.', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Excluded Pages', 'wp-preloader' ); ?></th><td><input type="text" name="wpp_settings[excluded_pages]" value="<?php echo esc_attr( $o['excluded_pages'] ); ?>" class="regular-text" placeholder="contact, 42, about-us"><p class="description"><?php esc_html_e( 'Comma-separated page slugs or IDs.', 'wp-preloader' ); ?></p></td></tr>
				</table></div>
			</div>

			<div id="tab-design" class="wpp-tab-panel">
				<div class="wpp-card"><h2><?php esc_html_e( 'Background', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Type', 'wp-preloader' ); ?></th><td><select name="wpp_settings[bg_type]"><option value="color" <?php selected( $o['bg_type'], 'color' ); ?>><?php esc_html_e( 'Solid Color', 'wp-preloader' ); ?></option><option value="gradient" <?php selected( $o['bg_type'], 'gradient' ); ?>><?php esc_html_e( 'Gradient (Two Colors)', 'wp-preloader' ); ?></option></select></td></tr>
				<tr class="wpp-bg-field wpp-bg-color wpp-bg-gradient"><th><?php esc_html_e( 'Color 1', 'wp-preloader' ); ?></th><td><input type="text" id="bg_color" name="wpp_settings[bg_color]" value="<?php echo esc_attr( $o['bg_color'] ); ?>" class="wpp-color-picker"></td></tr>
				<tr class="wpp-bg-field wpp-bg-gradient"><th><?php esc_html_e( 'Color 2', 'wp-preloader' ); ?></th><td><input type="text" id="bg_color2" name="wpp_settings[bg_color2]" value="<?php echo esc_attr( $o['bg_color2'] ); ?>" class="wpp-color-picker"></td></tr>
				<tr class="wpp-bg-field wpp-bg-gradient"><th><?php esc_html_e( 'Direction (°)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[bg_gradient_dir]" value="<?php echo esc_attr( $o['bg_gradient_dir'] ); ?>" min="0" max="360" class="small-text"> °<p class="description"><?php esc_html_e( '0=top 90=right 135=diagonal 180=bottom', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Opacity (%)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[bg_opacity]" value="<?php echo esc_attr( $o['bg_opacity'] ); ?>" min="10" max="100" class="small-text"> %</td></tr>
				</table></div>
				<div class="wpp-card"><h2><?php esc_html_e( 'Spinner', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Spinner Type', 'wp-preloader' ); ?></th><td><select name="wpp_settings[spinner_type]">
				<?php
				foreach ( $spinners as $v => $l ) {
					echo '<option value="' . esc_attr( $v ) . '" ' . selected( $o['spinner_type'], $v, false ) . '>' . esc_html( $l ) . '</option>';}
				?>
				</select></td></tr>
				<tr><th><?php esc_html_e( 'Spinner Color', 'wp-preloader' ); ?></th><td><input type="text" id="spinner_color" name="wpp_settings[spinner_color]" value="<?php echo esc_attr( $o['spinner_color'] ); ?>" class="wpp-color-picker"></td></tr>
				</table></div>
				<div class="wpp-card"><h2><?php esc_html_e( 'Custom Image / GIF', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Image URL', 'wp-preloader' ); ?></th><td><input type="text" id="custom_image_url" name="wpp_settings[custom_image_url]" value="<?php echo esc_attr( $o['custom_image_url'] ); ?>" class="regular-text"> <button type="button" class="button wpp-upload-btn" data-target="custom_image_url"><?php esc_html_e( 'Select', 'wp-preloader' ); ?></button> <button type="button" class="button wpp-remove-btn" data-target="custom_image_url"><?php esc_html_e( 'Remove', 'wp-preloader' ); ?></button>
				<?php
				if ( $o['custom_image_url'] ) :
					?>
					<br><img id="wpp-img-prev" src="<?php echo esc_url( $o['custom_image_url'] ); ?>" style="max-width:100px;margin-top:8px">
					<?php
else :
	?>
					<img id="wpp-img-prev" src="" style="display:none;max-width:100px;margin-top:8px"><?php endif; ?></td></tr>
				<tr><th><?php esc_html_e( 'Image Width (px)', 'wp-preloader' ); ?></th><td><input type="number" id="image_width" name="wpp_settings[image_width]" value="<?php echo esc_attr( $o['image_width'] ); ?>" min="20" max="400" class="small-text"> px</td></tr>
				</table></div>
				<div class="wpp-card"><h2><?php esc_html_e( 'Exit Animation', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Animation', 'wp-preloader' ); ?></th><td><select name="wpp_settings[exit_animation]"><option value="fade" <?php selected( $o['exit_animation'], 'fade' ); ?>><?php esc_html_e( 'Fade Out (default)', 'wp-preloader' ); ?></option><option value="slide-up" <?php selected( $o['exit_animation'], 'slide-up' ); ?>><?php esc_html_e( 'Slide Up', 'wp-preloader' ); ?></option><option value="zoom-out" <?php selected( $o['exit_animation'], 'zoom-out' ); ?>><?php esc_html_e( 'Zoom Out', 'wp-preloader' ); ?></option></select><p class="description"><?php esc_html_e( 'How the preloader disappears.', 'wp-preloader' ); ?></p></td></tr>
				</table></div>
			</div>

			<div id="tab-logo" class="wpp-tab-panel">
				<div class="wpp-card"><h2><?php esc_html_e( 'Logo', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Show Logo', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[show_logo]" value="1" <?php checked( $o['show_logo'], '1' ); ?>><span class="wpp-toggle-slider"></span></label><p class="description"><?php esc_html_e( 'Display your logo above the spinner.', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Logo URL', 'wp-preloader' ); ?></th><td><input type="text" id="logo_url" name="wpp_settings[logo_url]" value="<?php echo esc_attr( $o['logo_url'] ); ?>" class="regular-text"> <button type="button" class="button wpp-upload-btn" data-target="logo_url"><?php esc_html_e( 'Select Logo', 'wp-preloader' ); ?></button> <button type="button" class="button wpp-remove-btn" data-target="logo_url"><?php esc_html_e( 'Remove', 'wp-preloader' ); ?></button>
				<?php
				if ( $o['logo_url'] ) :
					?>
					<br><img id="wpp-logo-prev" src="<?php echo esc_url( $o['logo_url'] ); ?>" style="max-width:120px;margin-top:8px;background:#1a1a2e;padding:8px;border-radius:4px">
					<?php
else :
	?>
					<img id="wpp-logo-prev" src="" style="display:none;max-width:120px;margin-top:8px"><?php endif; ?></td></tr>
				<tr><th><?php esc_html_e( 'Logo Width (px)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[logo_width]" value="<?php echo esc_attr( $o['logo_width'] ); ?>" min="40" max="400" class="small-text"> px</td></tr>
				</table></div>
				<div class="wpp-card"><h2><?php esc_html_e( 'Loading Text', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Show Text', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[show_text]" value="1" <?php checked( $o['show_text'], '1' ); ?>><span class="wpp-toggle-slider"></span></label><p class="description"><?php esc_html_e( 'Display a text label below the spinner.', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Text', 'wp-preloader' ); ?></th><td><input type="text" name="wpp_settings[loading_text]" value="<?php echo esc_attr( $o['loading_text'] ); ?>" class="regular-text" placeholder="Loading..."></td></tr>
				<tr><th><?php esc_html_e( 'Text Color', 'wp-preloader' ); ?></th><td><input type="text" id="text_color" name="wpp_settings[text_color]" value="<?php echo esc_attr( $o['text_color'] ); ?>" class="wpp-color-picker"></td></tr>
				<tr><th><?php esc_html_e( 'Text Size (px)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[text_size]" value="<?php echo esc_attr( $o['text_size'] ); ?>" min="10" max="48" class="small-text"> px</td></tr>
				</table></div>
			</div>

			<div id="tab-progress" class="wpp-tab-panel">
				<div class="wpp-card"><h2><?php esc_html_e( 'Progress Bar', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Show Progress Bar', 'wp-preloader' ); ?></th><td><label class="wpp-toggle"><input type="checkbox" name="wpp_settings[show_progress]" value="1" <?php checked( $o['show_progress'], '1' ); ?>><span class="wpp-toggle-slider"></span></label><p class="description"><?php esc_html_e( 'Animated progress bar along the top or bottom edge.', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Bar Color', 'wp-preloader' ); ?></th><td><input type="text" id="progress_color" name="wpp_settings[progress_color]" value="<?php echo esc_attr( $o['progress_color'] ); ?>" class="wpp-color-picker"></td></tr>
				<tr><th><?php esc_html_e( 'Bar Height (px)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[progress_height]" value="<?php echo esc_attr( $o['progress_height'] ); ?>" min="1" max="10" class="small-text"> px</td></tr>
				<tr><th><?php esc_html_e( 'Bar Position', 'wp-preloader' ); ?></th><td><select name="wpp_settings[progress_position]"><option value="top" <?php selected( $o['progress_position'], 'top' ); ?>><?php esc_html_e( 'Top', 'wp-preloader' ); ?></option><option value="bottom" <?php selected( $o['progress_position'], 'bottom' ); ?>><?php esc_html_e( 'Bottom', 'wp-preloader' ); ?></option></select></td></tr>
				</table></div>
			</div>

			<div id="tab-timing" class="wpp-tab-panel">
				<div class="wpp-card"><h2><?php esc_html_e( 'Timing & Animation', 'wp-preloader' ); ?></h2>
				<table class="form-table">
				<tr><th><?php esc_html_e( 'Minimum Display Time (ms)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[min_display_time]" value="<?php echo esc_attr( $o['min_display_time'] ); ?>" min="0" max="5000" class="small-text"> ms<p class="description"><?php esc_html_e( 'Min time shown even if page loads instantly.', 'wp-preloader' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Exit Duration (ms)', 'wp-preloader' ); ?></th><td><input type="number" name="wpp_settings[fade_duration]" value="<?php echo esc_attr( $o['fade_duration'] ); ?>" min="100" max="3000" class="small-text"> ms</td></tr>
				</table></div>
			</div>

			<?php submit_button( __( 'Save Settings', 'wp-preloader' ) ); ?>
		</form>
		</div>

		<div class="wpp-admin-preview-panel">
			<div class="wpp-card">
				<h2><?php esc_html_e( '👁️ Live Preview', 'wp-preloader' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Updates as you change settings.', 'wp-preloader' ); ?></p>
				<div id="wpp-live-preview"><div id="wpp-preview-inner"><div class="wpp-spinner wpp-spinner--<?php echo esc_attr( $o['spinner_type'] ); ?>"><span></span></div></div></div>
			</div>
			<div class="wpp-card" style="background:#f8f9fa">
				<h2><?php esc_html_e( 'ℹ️ How It Works', 'wp-preloader' ); ?></h2>
				<p style="font-size:12px;color:#3c434a;line-height:1.6"><?php esc_html_e( 'WP Preloader v2.1 auto-injects — no shortcode or theme editing needed!', 'wp-preloader' ); ?></p>
				<p style="font-size:11px;color:#646970;margin-top:8px"><?php esc_html_e( 'Legacy shortcode [new_loader] still supported.', 'wp-preloader' ); ?></p>
			</div>
		</div>
		</div>
	</div>
	<style>
	.wpp-admin-wrap h1{display:flex;align-items:center;gap:10px;}
	.wpp-version{font-size:13px;font-weight:400;color:#666;background:#f0f0f0;padding:2px 8px;border-radius:10px;}
	.wpp-admin-layout{display:grid;grid-template-columns:1fr 300px;gap:20px;margin-top:20px;}
	.wpp-card{background:#fff;border:1px solid #c3c4c7;border-radius:4px;padding:20px 24px;margin-bottom:16px;box-shadow:0 1px 1px rgba(0,0,0,.04);}
	.wpp-card h2{margin-top:0;padding-bottom:12px;border-bottom:1px solid #f0f0f0;font-size:15px;}
	.wpp-tabs{display:flex;flex-wrap:wrap;gap:4px;margin-bottom:16px;}
	.wpp-tab-btn{background:#f6f7f7;border:1px solid #c3c4c7;border-radius:3px;padding:7px 14px;font-size:12px;cursor:pointer;font-family:inherit;}
	.wpp-tab-btn.active{background:#2271b1;color:#fff;border-color:#2271b1;}
	.wpp-tab-panel{display:none;}
	.wpp-tab-panel.active{display:block;}
	.wpp-toggle{position:relative;display:inline-block;width:44px;height:24px;}
	.wpp-toggle input{opacity:0;width:0;height:0;}
	.wpp-toggle-slider{position:absolute;cursor:pointer;inset:0;background:#ccc;border-radius:24px;transition:.3s;}
	.wpp-toggle-slider:before{position:absolute;content:"";height:18px;width:18px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:.3s;}
	.wpp-toggle input:checked+.wpp-toggle-slider{background:#2271b1;}
	.wpp-toggle input:checked+.wpp-toggle-slider:before{transform:translateX(20px);}
	#wpp-live-preview{width:100%;height:220px;border-radius:6px;display:flex;align-items:center;justify-content:center;background:#1a1a2e;margin-top:10px;position:relative;overflow:hidden;}
	#wpp-preview-inner{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;z-index:1;position:relative;}
	@media(max-width:960px){.wpp-admin-layout{grid-template-columns:1fr;}}
	</style>
	<?php
}

add_shortcode( 'new_loader', 'wpp_shortcode' );

/**
 * Legacy shortcode stub — kept for backwards compatibility.
 *
 * @return string Empty string.
 */
function wpp_shortcode() {
	return '';
}
