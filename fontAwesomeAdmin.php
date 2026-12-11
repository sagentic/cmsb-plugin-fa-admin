<?php
/*
Plugin Name: Font Awesome Admin
Description: Use a custom Font Awesome kit instead of the default Font Awesome library. Configure your kit URL through the admin interface.
Version: 1.01
CMS Version Required: 3.65
Author: Sagentic Web Design
Author URI: https://www.sagentic.com
*/

// Don't run from command-line (cron scripts can error when certain CGI env vars aren't set)
if (inCLI()) {
	return;
}

// Plugin constants
$GLOBALS['FONTAWESOMEADMIN_VERSION'] = '1.01';

// Load helper functions
require_once __DIR__ . '/fontAwesomeAdmin_functions.php';

/**
 * Replace Font Awesome CSS link with custom kit script
 *
 * @param string $html The CDN include HTML
 * @return string Modified HTML or empty string
 */
function fontAwesomeAdmin_replaceFontAwesomeLink(string $html): string
{
	$settings = fontAwesomeAdmin_loadSettings();

	// Replace Font Awesome CSS with kit script
	if (preg_match("|font-awesome/.*?/all.min.css|i", $html)) {
		$kitUrl = htmlencode($settings['kitUrl']);
		$html = '<script src="' . $kitUrl . '" crossorigin="anonymous"></script>';
	}

	// Remove v4-shims CSS (kit handles this)
	if (preg_match("|font-awesome/.*?/v4-shims.min.css|i", $html)) {
		$html = '';
	}

	return $html;
}

// Register hooks - only if plugin is enabled
$settings = fontAwesomeAdmin_loadSettings();
if ($settings['enabled'] && !empty($settings['kitUrl'])) {
	Plugin::on('includeCDN', fontAwesomeAdmin_replaceFontAwesomeLink(...), -1);
}

// Load admin UI (only in admin area)
if (defined('IS_CMS_ADMIN')) {
	require_once __DIR__ . '/fontAwesomeAdmin_admin.php';

	// Register admin menu pages
	pluginAction_addHandlerAndLink(t('Font Awesome Admin'), 'fontAwesomeAdmin_adminDashboard', 'admins', 'allowGetWithParams'); // GET is read-only: shows the dashboard. Changes need a post with the CSRF token
	pluginAction_addHandler('fontAwesomeAdmin_adminSettings', 'admins', 'allowGetWithParams'); // GET is read-only: shows the settings form. Changes need a post with the CSRF token
	pluginAction_addHandler('fontAwesomeAdmin_adminHelp', 'admins', 'allowGetWithParams'); // GET is read-only: shows the help page. Changes need a post with the CSRF token
}
