/* global wp */
jQuery( document ).ready( function ( $ ) {
	'use strict';

	// Initialize color pickers.
	$( '.wpp-color-picker' ).wpColorPicker( {
		change: function () { wppPreview(); },
	} );

	// Media upload buttons.
	$( '.wpp-upload-btn' ).on( 'click', function ( e ) {
		e.preventDefault();
		var target = $( this ).data( 'target' );
		var frame  = wp.media( {
			title:    'Select',
			button:   { text: 'Use' },
			multiple: false,
		} );
		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			$( '#' + target ).val( attachment.url );
			if ( 'logo_url' === target ) {
				$( '#wpp-logo-prev' ).attr( 'src', attachment.url ).show();
			}
			if ( 'custom_image_url' === target ) {
				$( '#wpp-img-prev' ).attr( 'src', attachment.url ).show();
			}
			wppPreview();
		} );
		frame.open();
	} );

	// Media remove buttons.
	$( '.wpp-remove-btn' ).on( 'click', function ( e ) {
		e.preventDefault();
		var target = $( this ).data( 'target' );
		$( '#' + target ).val( '' );
		if ( 'logo_url' === target ) {
			$( '#wpp-logo-prev' ).hide();
		}
		if ( 'custom_image_url' === target ) {
			$( '#wpp-img-prev' ).hide();
		}
		wppPreview();
	} );

	// Tab switching.
	$( '.wpp-tab-btn' ).on( 'click', function () {
		$( '.wpp-tab-btn' ).removeClass( 'active' );
		$( '.wpp-tab-panel' ).removeClass( 'active' );
		$( this ).addClass( 'active' );
		$( '#' + $( this ).data( 'tab' ) ).addClass( 'active' );
	} );

	// Background type toggle.
	$( "select[name='wpp_settings[bg_type]']" ).on( 'change', function () {
		$( '.wpp-bg-field' ).hide();
		$( '.wpp-bg-' + $( this ).val() ).show();
	} ).trigger( 'change' );

	// Update preview on any input change.
	$( 'input, select' ).on( 'change input', function () {
		wppPreview();
	} );

	// Initial preview render.
	wppPreview();

	/**
	 * Build and update the live settings preview panel.
	 */
	function wppPreview() {
		var bgType        = $( "select[name='wpp_settings[bg_type]']" ).val();
		var color1        = $( '#bg_color' ).val()    || '#1a1a2e';
		var color2        = $( '#bg_color2' ).val()   || '#16213e';
		var gradDir       = $( "[name='wpp_settings[bg_gradient_dir]']" ).val() || 135;
		var opacity       = ( $( "[name='wpp_settings[bg_opacity]']" ).val() || 100 ) / 100;
		var spinnerColor  = $( '#spinner_color' ).val() || '#fff';
		var spinnerType   = $( "select[name='wpp_settings[spinner_type]']" ).val();
		var imageUrl      = $( '#custom_image_url' ).val();
		var imageWidth    = $( '#image_width' ).val() || 80;
		var showLogo      = $( "[name='wpp_settings[show_logo]']" ).is( ':checked' );
		var logoUrl       = $( '#logo_url' ).val();
		var logoWidth     = $( "[name='wpp_settings[logo_width]']" ).val() || 120;
		var showText      = $( "[name='wpp_settings[show_text]']" ).is( ':checked' );
		var loadingText   = $( "[name='wpp_settings[loading_text]']" ).val() || 'Loading...';
		var textColor     = $( '#text_color' ).val() || '#fff';
		var showProgress  = $( "[name='wpp_settings[show_progress]']" ).is( ':checked' );
		var progressColor = $( '#progress_color' ).val() || '#6366f1';

		var preview = $( '#wpp-live-preview' );

		// Apply background.
		if ( 'gradient' === bgType ) {
			preview.css( 'background', 'linear-gradient(' + gradDir + 'deg,' + color1 + ',' + color2 + ')' )
				.css( 'opacity', opacity );
		} else {
			var r = parseInt( color1.slice( 1, 3 ), 16 );
			var g = parseInt( color1.slice( 3, 5 ), 16 );
			var b = parseInt( color1.slice( 5, 7 ), 16 );
			preview.css( 'background', 'rgba(' + r + ',' + g + ',' + b + ',' + opacity + ')' )
				.css( 'opacity', '' );
		}

		// Build spinner inner HTML.
		var spinnerInner;
		if ( 'dots' === spinnerType ) {
			spinnerInner = '<span></span><span></span><span></span>';
		} else if ( 'bars' === spinnerType ) {
			spinnerInner = '<span></span><span></span><span></span><span></span>';
		} else if ( 'pulse' === spinnerType || 'clock' === spinnerType ) {
			spinnerInner = '<span></span><span></span>';
		} else {
			spinnerInner = '<span></span>';
		}

		// Assemble preview HTML.
		var progressHtml = showProgress
			? '<div style="position:absolute;top:0;left:0;right:0;height:3px;background:rgba(255,255,255,.1)"><div style="width:60%;height:100%;background:' + progressColor + '"></div></div>'
			: '';
		var logoHtml = ( showLogo && logoUrl )
			? '<div style="margin-bottom:8px"><img src="' + logoUrl + '" style="width:' + logoWidth + 'px;height:auto"></div>'
			: '';
		var spinnerHtml = imageUrl
			? '<img src="' + imageUrl + '" style="width:' + imageWidth + 'px">'
			: '<div class="wpp-spinner wpp-spinner--' + spinnerType + '" style="--wpp-spinner-color:' + spinnerColor + '">' + spinnerInner + '</div>';
		var textHtml = showText
			? '<div style="color:' + textColor + ';font-size:14px;opacity:.75;letter-spacing:.08em;margin-top:4px">' + loadingText + '</div>'
			: '';

		$( '#wpp-preview-inner' ).html( progressHtml + logoHtml + spinnerHtml + textHtml );
	}
} );
