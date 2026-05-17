<?php
/**
 * Admin menu registration.
 *
 * @package Donatico\Admin
 */

declare(strict_types=1);

namespace Donatico\Admin;

use Donatico\Database\DonationRepository;

/**
 * Registers the Donatico top-level admin menu and all submenus.
 *
 * DonationsList is NOT stored as a property — it extends WP_List_Table and
 * must only be instantiated inside a page-render callback (after admin screens
 * are initialised), never during plugins_loaded or admin_menu hook registration.
 */
class Menu {

	/** @var Dashboard */
	private Dashboard $dashboard;

	/** @var DonationRepository Passed to DonationsList at render time. */
	private DonationRepository $repository;

	/** @var Settings */
	private Settings $settings;

	/** @var FormDesigner */
	private FormDesigner $designer;

	/**
	 * @param Dashboard          $dashboard
	 * @param DonationRepository $repository  Injected so DonationsList can be built lazily.
	 * @param Settings           $settings
	 * @param FormDesigner       $designer
	 */
	public function __construct(
		Dashboard $dashboard,
		DonationRepository $repository,
		Settings $settings,
		FormDesigner $designer
	) {
		$this->dashboard  = $dashboard;
		$this->repository = $repository;
		$this->settings   = $settings;
		$this->designer   = $designer;
	}

	/**
	 * Register all admin menus.
	 * Hooked to admin_menu.
	 *
	 * @return void
	 */
	public function registerMenus(): void {
		// Top-level menu — also acts as the Dashboard page.
		add_menu_page(
			__( 'Donatico', 'donatico' ),
			__( 'Donatico', 'donatico' ),
			'manage_options',
			'donatico',
			array( $this->dashboard, 'render' ),
			$this->getMenuIcon(),
			30
		);

		// Rename the auto-generated first submenu item.
		add_submenu_page(
			'donatico',
			__( 'Dashboard — Donatico', 'donatico' ),
			__( 'Dashboard', 'donatico' ),
			'manage_options',
			'donatico',
			array( $this->dashboard, 'render' )
		);

		add_submenu_page(
			'donatico',
			__( 'Donations — Donatico', 'donatico' ),
			__( 'Donations', 'donatico' ),
			'manage_options',
			'donatico-donations',
			function () {
				// DonationsList extends WP_List_Table — instantiate here, inside the
				// page callback, so convert_to_screen() is available (screens are
				// initialised by the time WordPress calls this closure).
				( new DonationsList( $this->repository ) )->render();
			}
		);

		add_submenu_page(
			'donatico',
			__( 'Form Designer — Donatico', 'donatico' ),
			__( 'Form Designer', 'donatico' ),
			'manage_options',
			'donatico-form-designer',
			array( $this->designer, 'render' )
		);

		add_submenu_page(
			'donatico',
			__( 'Settings — Donatico', 'donatico' ),
			__( 'Settings', 'donatico' ),
			'manage_options',
			'donatico-settings',
			array( $this->settings, 'render' )
		);
	}

	/**
	 * Base64-encoded emerald SVG heart used as the menu icon.
	 *
	 * @return string
	 */
	private function getMenuIcon(): string {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="#10b981">'
			. '<path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>'
			. '</svg>';

		return 'data:image/svg+xml;base64,' . base64_encode( $svg );
	}
}
