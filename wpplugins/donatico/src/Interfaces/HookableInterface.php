<?php
/**
 * Interface for any class that registers WordPress hooks.
 *
 * @package Donatico\Interfaces
 */

declare(strict_types=1);

namespace Donatico\Interfaces;

/**
 * Any class responsible for registering WordPress actions or filters
 * must implement this interface.
 */
interface HookableInterface {

	/**
	 * Register all WordPress actions and filters for this component.
	 *
	 * @return void
	 */
	public function registerHooks(): void;
}
