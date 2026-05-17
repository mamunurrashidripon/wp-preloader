<?php
/**
 * Exception for Stripe-specific errors.
 *
 * @package Donatico\Exceptions
 */

declare(strict_types=1);

namespace Donatico\Exceptions;

/**
 * Thrown for Donatico-level Stripe errors (e.g. missing API key, bad
 * configuration). Distinguished from \Stripe\Exception\* which covers
 * network and API-level failures from the Stripe SDK itself.
 */
class StripeException extends \RuntimeException {}
