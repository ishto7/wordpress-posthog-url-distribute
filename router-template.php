<?php
/**
 * Template Name: URL Redirect Experiment with PostHog & WP
 * Description: Server-side landing page variant router with signed cookie persistence.
 */

defined('ABSPATH') || exit;

/**
 * Configuration
 */
const LP_ROUTER_COOKIE_TTL     = 7776000; // 90 days
const EXPERIMENT_FEATUREFLAG = '000-mock';
const LP_ROUTER_COOKIE_NAME    = 'ph_experiment_' . EXPERIMENT_FEATUREFLAG;

/**
 * Map variant keys to template files in this theme.
 * Use paths relative to the active theme root.
 */
function lp_router_template_map(): array {
	return [
		'control' => 'page-control.php',
		'test-group-01' => 'page-test-g01.php',
	];
}

/**
 * Optional weighted allocation.
 * Values do not need to total 100; they are treated as relative weights.
 */
function lp_router_variant_weights(): array {
	return [
		'control' => 1,
		'test-group-01' => 1,
	];
}

/**
 * Secret used to sign the cookie payload.
 * AUTH_SALT / SECURE_AUTH_SALT are standard WordPress secrets.
 */
function lp_router_secret(): string {
	if (defined('AUTH_SALT') && AUTH_SALT) {
		return AUTH_SALT;
	}

	if (defined('SECURE_AUTH_SALT') && SECURE_AUTH_SALT) {
		return SECURE_AUTH_SALT;
	}

	return wp_salt('auth');
}

/**
 * Build signed cookie value.
 * Format: variant|expires|signature
 */
function lp_router_sign_cookie(string $variant, int $expires): string {
	$data = $variant . '|' . $expires;
	$sig  = hash_hmac('sha256', $data, lp_router_secret());

	return $variant . '|' . $expires . '|' . $sig;
}

/**
 * Validate and parse signed cookie.
 */
function lp_router_read_valid_cookie(): ?string {
	if (empty($_COOKIE[LP_ROUTER_COOKIE_NAME])) {
		return null;
	}

	$raw = wp_unslash($_COOKIE[LP_ROUTER_COOKIE_NAME]);
	$parts = explode('|', $raw);

	if (count($parts) !== 3) {
		return null;
	}

	[$variant, $expires, $sig] = $parts;

	if (!ctype_digit((string) $expires)) {
		return null;
	}

	$expires = (int) $expires;

	if ($expires < time()) {
		return null;
	}

	$template_map = lp_router_template_map();

	if (!isset($template_map[$variant])) {
		return null;
	}

	$expected = hash_hmac('sha256', $variant . '|' . $expires, lp_router_secret());

	if (!hash_equals($expected, $sig)) {
		return null;
	}

	return $variant;
}

/**
 * Weighted random assignment.
 */
function lp_router_assign_variant(): string {
	$weights = lp_router_variant_weights();

	$total = 0;
	foreach ($weights as $variant => $weight) {
		if ($weight > 0 && array_key_exists($variant, lp_router_template_map())) {
			$total += $weight;
		}
	}

	if ($total <= 0) {
		$keys = array_keys(lp_router_template_map());
		return $keys[array_rand($keys)];
	}

	$roll = random_int(1, $total);
	$running = 0;

	foreach ($weights as $variant => $weight) {
		if ($weight <= 0 || !array_key_exists($variant, lp_router_template_map())) {
			continue;
		}

		$running += $weight;
		if ($roll <= $running) {
			return $variant;
		}
	}

	$keys = array_keys(lp_router_template_map());
	return $keys[array_rand($keys)];
}

/**
 * Persist cookie.
 */
function lp_router_set_cookie(string $variant): void {
	$expires = time() + LP_ROUTER_COOKIE_TTL;
	$value   = lp_router_sign_cookie($variant, $expires);

	$secure = is_ssl();

	// PHP 7.3+ array syntax for SameSite support.
	setcookie(
		LP_ROUTER_COOKIE_NAME,
		$value,
		[
			'expires'  => $expires,
			'path'     => COOKIEPATH ? COOKIEPATH : '/',
			'domain'   => COOKIE_DOMAIN ?: '',
			'secure'   => $secure,
			'httponly' => true,
			'samesite' => 'Lax',
		]
	);

	// Make the value immediately available during this same request if needed.
	$_COOKIE[LP_ROUTER_COOKIE_NAME] = $value;
}

/**
 * Resolve assignment.
 */
function lp_router_get_assignment(): string {
	$variant = lp_router_read_valid_cookie();

	if ($variant !== null) {
		return $variant;
	}

	$variant = lp_router_assign_variant();
	lp_router_set_cookie($variant);

	return $variant;
}

/**
 * Main router execution.
 */
$variant      = lp_router_get_assignment();
$template_map = lp_router_template_map();
$template_rel = $template_map[$variant] ?? $template_map[array_key_first($template_map)];

if (!$template_rel) {
	status_header(500);
	wp_die('Landing page router misconfiguration: no template found for assigned variant.');
}

$template_abs = locate_template($template_rel, false, false);

if (!$template_abs || !file_exists($template_abs)) {
	status_header(500);
	wp_die('Landing page router misconfiguration: template file not found.');
}

/**
 * Expose assignment to the included template.
 * Templates can read:
 *   get_query_var('lp_variant')
 *   get_query_var('lp_experiment_key')
 */
set_query_var('lp_variant', $variant);
set_query_var('lp_experiment_key', EXPERIMENT_FEATUREFLAG);

/**
 * Optional global if you prefer global access inside templates.
 */
$GLOBALS['lp_router_assignment'] = [
	'experiment' => EXPERIMENT_FEATUREFLAG,
	'variant'    => $variant,
];

/**
 * Include the selected template with no redirect and no URL change.
 */
include $template_abs;
exit;
