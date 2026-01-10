<?php
/**
 * Font Awesome Admin Plugin - Helper Functions
 *
 * @package FontAwesomeAdmin
 */

/**
 * Get default plugin settings
 *
 * @return array Default settings array
 */
function fontAwesomeAdmin_getDefaultSettings(): array
{
	return [
		'enabled'      => false,
		'kitUrl'       => '',
		'lastModified' => null,
	];
}

/**
 * Load plugin settings from JSON file
 *
 * Merges saved settings with defaults to ensure all keys exist.
 *
 * @return array Settings array
 */
function fontAwesomeAdmin_loadSettings(): array
{
	$file = __DIR__ . '/fontAwesomeAdmin_settings.json';
	$defaults = fontAwesomeAdmin_getDefaultSettings();

	if (!file_exists($file)) {
		return $defaults;
	}

	$json = file_get_contents($file);
	$settings = json_decode($json, true);

	return array_merge($defaults, $settings ?: []);
}

/**
 * Save plugin settings to JSON file
 *
 * @param array $settings Settings to save
 * @return bool Success status
 */
function fontAwesomeAdmin_saveSettings(array $settings): bool
{
	$file = __DIR__ . '/fontAwesomeAdmin_settings.json';
	$settings['lastModified'] = date('Y-m-d H:i:s');
	$json = json_encode($settings, JSON_PRETTY_PRINT);
	return file_put_contents($file, $json) !== false;
}

/**
 * Validate Font Awesome kit URL format
 *
 * @param string $url The kit URL to validate
 * @return array ['valid' => bool, 'message' => string]
 */
function fontAwesomeAdmin_validateKitUrl(string $url): array
{
	$url = trim($url);

	// Empty URL is valid (just means disabled)
	if (empty($url)) {
		return [
			'valid'   => true,
			'message' => '',
		];
	}

	// Must be HTTPS
	if (!str_starts_with($url, 'https://')) {
		return [
			'valid'   => false,
			'message' => t('Kit URL must use HTTPS'),
		];
	}

	// Must be from Font Awesome
	if (!preg_match('|^https://kit\.fontawesome\.com/[a-zA-Z0-9]+\.js$|', $url)) {
		return [
			'valid'   => false,
			'message' => t('Invalid Font Awesome kit URL format. Expected: https://kit.fontawesome.com/YOURCODE.js'),
		];
	}

	return [
		'valid'   => true,
		'message' => '',
	];
}

/**
 * Get kit code from full URL
 *
 * @param string $url The full kit URL
 * @return string The kit code or empty string
 */
function fontAwesomeAdmin_getKitCode(string $url): string
{
	if (preg_match('|/([a-zA-Z0-9]+)\.js$|', $url, $matches)) {
		return $matches[1];
	}
	return '';
}
