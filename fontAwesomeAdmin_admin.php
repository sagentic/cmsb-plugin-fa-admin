<?php
/**
 * Font Awesome Admin Plugin - Admin UI Pages
 *
 * @package FontAwesomeAdmin
 */

/**
 * Generate plugin navigation bar
 *
 * @param string $currentPage Current page identifier
 * @return string HTML for navigation bar
 */
function fontAwesomeAdmin_getPluginNav(string $currentPage): string
{
	$pages = [
		'dashboard' => ['label' => t('Dashboard'), 'action' => 'fontAwesomeAdmin_adminDashboard'],
		'settings'  => ['label' => t('Settings'), 'action' => 'fontAwesomeAdmin_adminSettings'],
		'help'      => ['label' => t('Help'), 'action' => 'fontAwesomeAdmin_adminHelp'],
	];

	$html = '<nav aria-label="' . t('Font Awesome Admin plugin navigation') . '"><div class="btn-group" role="group" style="margin-bottom:20px">';
	foreach ($pages as $key => $page) {
		$isActive = ($key === $currentPage);
		$btnClass = $isActive ? 'btn btn-primary' : 'btn btn-default';
		$ariaCurrent = $isActive ? ' aria-current="page"' : '';
		$html .= '<a href="?_pluginAction=' . $page['action'] . '" class="' . $btnClass . '"' . $ariaCurrent . '>' . $page['label'] . '</a>';
	}
	$html .= '</div></nav>';

	return $html;
}

/**
 * Dashboard page - default landing page
 *
 * Shows current kit status and configuration overview
 *
 * @return void
 */
function fontAwesomeAdmin_adminDashboard(): void
{
	$settings = fontAwesomeAdmin_loadSettings();

	$adminUI = [];

	$adminUI['PAGE_TITLE'] = [
		t("Plugins") => '?menu=admin&action=plugins',
		t("Font Awesome Admin"),
	];

	$content = '';

	// Plugin navigation
	$content .= fontAwesomeAdmin_getPluginNav('dashboard');

	// Plugin Status Section
	$content .= '<div class="separator"><div>' . t('Plugin Status') . '</div></div>';

	$content .= '<p class="help-block" style="margin-top:0;margin-bottom:15px">' . t('Current configuration status for your Font Awesome kit integration.') . '</p>';

	$content .= '<div class="form-horizontal">';

	// Status
	$content .= '<div class="form-group" style="margin-bottom:8px">';
	$content .= '<label class="col-sm-2 control-label" style="padding-top:0">' . t('Status') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<p class="form-control-static" style="padding-top:0;padding-bottom:0;margin-bottom:0;min-height:0">';
	if ($settings['enabled'] && !empty($settings['kitUrl'])) {
		$content .= '<strong style="color:#28a745"><i class="fa-duotone fa-solid fa-check" aria-hidden="true"></i> ' . t('Active') . '</strong>';
	} else {
		$content .= '<strong style="color:#dc3545"><i class="fa-duotone fa-solid fa-xmark" aria-hidden="true"></i> ' . t('Inactive') . '</strong>';
	}
	$content .= '</p></div></div>';

	// Kit URL
	$content .= '<div class="form-group" style="margin-bottom:8px">';
	$content .= '<label class="col-sm-2 control-label" style="padding-top:0">' . t('Kit URL') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<p class="form-control-static" style="padding-top:0;padding-bottom:0;margin-bottom:0;min-height:0">';
	if (!empty($settings['kitUrl'])) {
		$content .= '<code class="user-select-all">' . htmlencode($settings['kitUrl']) . '</code>';
		$content .= '<button type="button" class="btn btn-link btn-copy-icon" style="padding:0;margin-left:8px;border:none;background:none" onclick="copyToClipboard(\'' . htmlencode($settings['kitUrl']) . '\')" aria-label="' . t('Copy kit URL to clipboard') . '"><i class="fa-duotone fa-solid fa-copy text-info" aria-hidden="true"></i></button>';
	} else {
		$content .= '<span style="color:#6c757d">' . t('Not configured') . '</span>';
	}
	$content .= '</p></div></div>';

	// Kit Code
	$content .= '<div class="form-group" style="margin-bottom:8px">';
	$content .= '<label class="col-sm-2 control-label" style="padding-top:0">' . t('Kit Code') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<p class="form-control-static" style="padding-top:0;padding-bottom:0;margin-bottom:0;min-height:0">';
	if (!empty($settings['kitUrl'])) {
		$kitCode = fontAwesomeAdmin_getKitCode($settings['kitUrl']);
		$content .= '<code>' . htmlencode($kitCode) . '</code>';
	} else {
		$content .= '<span style="color:#6c757d">' . t('N/A') . '</span>';
	}
	$content .= '</p></div></div>';

	// Plugin Enabled
	$content .= '<div class="form-group" style="margin-bottom:8px">';
	$content .= '<label class="col-sm-2 control-label" style="padding-top:0">' . t('Plugin Enabled') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<p class="form-control-static" style="padding-top:0;padding-bottom:0;margin-bottom:0;min-height:0">';
	if ($settings['enabled']) {
		$content .= '<strong style="color:#28a745"><i class="fa-duotone fa-solid fa-check" aria-hidden="true"></i> ' . t('Yes') . '</strong>';
	} else {
		$content .= '<strong style="color:#dc3545"><i class="fa-duotone fa-solid fa-xmark" aria-hidden="true"></i> ' . t('No') . '</strong>';
	}
	$content .= '</p></div></div>';

	// Last Modified
	$content .= '<div class="form-group" style="margin-bottom:8px">';
	$content .= '<label class="col-sm-2 control-label" style="padding-top:0">' . t('Last Modified') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<p class="form-control-static" style="padding-top:0;padding-bottom:0;margin-bottom:0;min-height:0">';
	if ($settings['lastModified']) {
		$content .= '<strong>' . htmlencode($settings['lastModified']) . '</strong>';
	} else {
		$content .= '<span style="color:#6c757d">' . t('Never') . '</span>';
	}
	$content .= '</p></div></div>';

	// Plugin Version
	$content .= '<div class="form-group" style="margin-bottom:8px">';
	$content .= '<label class="col-sm-2 control-label" style="padding-top:0">' . t('Plugin Version') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<p class="form-control-static" style="padding-top:0;padding-bottom:0;margin-bottom:0;min-height:0">';
	$content .= '<strong>' . htmlencode($GLOBALS['FONTAWESOMEADMIN_VERSION']) . '</strong>';
	$content .= '</p></div></div>';

	$content .= '</div>'; // end form-horizontal

	// Quick Actions Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Quick Actions') . '</div></div>';

	$content .= '<p class="help-block" style="margin-top:0;margin-bottom:15px">' . t('Configure your Font Awesome kit or manage your kits on the Font Awesome website.') . '</p>';

	$content .= '<div style="margin-bottom:20px">';
	$content .= '<a href="?_pluginAction=fontAwesomeAdmin_adminSettings" class="btn btn-primary"><i class="fa-duotone fa-solid fa-gear" aria-hidden="true"></i> ' . t('Configure Settings') . '</a> ';
	$content .= '<a href="https://fontawesome.com/kits" target="_blank" rel="noopener" class="btn btn-default"><i class="fa-duotone fa-solid fa-external-link" aria-hidden="true"></i> ' . t('Manage Kits on Font Awesome') . ' <span class="sr-only">' . t('(opens in new tab)') . '</span></a>';
	$content .= '</div>';

	// How It Works Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('How It Works') . '</div></div>';

	$content .= '<p>' . t('This plugin replaces the default Font Awesome CSS files loaded by CMS Builder with your custom Font Awesome kit. This allows you to:') . '</p>';
	$content .= '<ul>';
	$content .= '<li>' . t('Use Font Awesome Pro icons if you have a Pro subscription') . '</li>';
	$content .= '<li>' . t('Customize which icon styles are loaded') . '</li>';
	$content .= '<li>' . t('Enable additional features like icon uploading') . '</li>';
	$content .= '<li>' . t('Reduce page load times by loading only what you need') . '</li>';
	$content .= '</ul>';

	// JavaScript for copy to clipboard
	$content .= '<script>
function copyToClipboard(text) {
	navigator.clipboard.writeText(text).then(function() {
		alert("' . t('Copied to clipboard!') . '");
	});
}
</script>';

	$adminUI['CONTENT'] = $content;
	adminUI($adminUI);
}

/**
 * Settings page - configure plugin options
 *
 * @return void
 */
function fontAwesomeAdmin_adminSettings(): void
{
	$message = '';
	$messageType = 'info';

	// Load current settings
	$settings = fontAwesomeAdmin_loadSettings();

	// Handle form submission
	if (($_REQUEST['saveSettings'] ?? '')) {
		security_dieOnInvalidCsrfToken();

		$kitUrl = trim($_POST['kitUrl'] ?? '');

		// Validate kit URL
		$validation = fontAwesomeAdmin_validateKitUrl($kitUrl);

		if (!$validation['valid']) {
			$message = $validation['message'];
			$messageType = 'danger';
		} else {
			// Update settings
			$settings['enabled'] = isset($_POST['enabled']);
			$settings['kitUrl'] = $kitUrl;

			if (fontAwesomeAdmin_saveSettings($settings)) {
				$message = t('Settings saved successfully');
				$messageType = 'success';
				// Reload settings to show updated values
				$settings = fontAwesomeAdmin_loadSettings();
			} else {
				$message = t('Error saving settings. Please check file permissions.');
				$messageType = 'danger';
			}
		}
	}

	$adminUI = [];

	$adminUI['PAGE_TITLE'] = [
		t("Plugins") => '?menu=admin&action=plugins',
		t("Font Awesome Admin") => '?_pluginAction=fontAwesomeAdmin_adminDashboard',
		t("Settings"),
	];

	$adminUI['FORM'] = ['name' => 'settingsForm', 'autocomplete' => 'off'];
	$adminUI['HIDDEN_FIELDS'] = [
		['name' => 'saveSettings', 'value' => '1'],
		['name' => '_pluginAction', 'value' => 'fontAwesomeAdmin_adminSettings'],
	];
	$adminUI['BUTTONS'] = [
		['name' => '_action=save', 'label' => t('Save Settings')],
	];

	$content = '';

	// Plugin navigation
	$content .= fontAwesomeAdmin_getPluginNav('settings');

	// Display message if any
	if ($message) {
		$content .= '<div class="alert alert-' . $messageType . '" role="alert">' . htmlencode($message) . '</div>';
	}

	// General Settings Section
	$content .= '<div class="separator"><div>' . t('General Settings') . '</div></div>';

	$content .= '<div class="form-horizontal">';

	// Enable checkbox
	$content .= '<div class="form-group">';
	$content .= '<div class="col-sm-2 control-label">' . t('Plugin Status') . '</div>';
	$content .= '<div class="col-sm-10">';
	$content .= '<div class="checkbox"><label>';
	$content .= '<input type="hidden" name="enabled" value="0">';
	$checked = $settings['enabled'] ? ' checked' : '';
	$content .= '<input type="checkbox" name="enabled" value="1"' . $checked . '> ';
	$content .= t('Enable Font Awesome Kit');
	$content .= '</label></div>';
	$content .= '<p class="help-block">' . t('When enabled, replaces default Font Awesome CSS with your custom kit.') . '</p>';
	$content .= '</div></div>';

	$content .= '</div>'; // end form-horizontal

	// Kit Configuration Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Kit Configuration') . '</div></div>';

	$content .= '<div class="form-horizontal">';

	// Kit URL field
	$content .= '<div class="form-group">';
	$content .= '<label for="kitUrl" class="col-sm-2 control-label">' . t('Kit URL') . '</label>';
	$content .= '<div class="col-sm-10">';
	$content .= '<input type="url" name="kitUrl" id="kitUrl" class="form-control" style="width:500px;display:inline-block" ';
	$content .= 'value="' . htmlencode($settings['kitUrl']) . '" ';
	$content .= 'placeholder="https://kit.fontawesome.com/YOURCODE.js">';
	$content .= '<p class="help-block" style="margin-top:8px">';
	$content .= t('Enter your Font Awesome kit URL. You can find this in your');
	$content .= ' <a href="https://fontawesome.com/kits" target="_blank" rel="noopener">';
	$content .= t('Font Awesome account');
	$content .= ' <span class="sr-only">' . t('(opens in new tab)') . '</span></a>.';
	$content .= '</p>';
	$content .= '</div></div>';

	$content .= '</div>'; // end form-horizontal

	// Instructions Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('How to Get Your Kit URL') . '</div></div>';

	$content .= '<ol>';
	$content .= '<li>' . t('Go to') . ' <a href="https://fontawesome.com/kits" target="_blank" rel="noopener">fontawesome.com/kits <span class="sr-only">' . t('(opens in new tab)') . '</span></a></li>';
	$content .= '<li>' . t('Sign in or create a free account') . '</li>';
	$content .= '<li>' . t('Create a new kit or select an existing one') . '</li>';
	$content .= '<li>' . t('Copy the kit URL from the embed code (looks like:') . ' <code>https://kit.fontawesome.com/YOURCODE.js</code>)</li>';
	$content .= '<li>' . t('Paste the URL above and save') . '</li>';
	$content .= '</ol>';

	$adminUI['CONTENT'] = $content;
	adminUI($adminUI);
}

/**
 * Help page - displays plugin documentation
 *
 * @return void
 */
function fontAwesomeAdmin_adminHelp(): void
{
	$adminUI = [];

	$adminUI['PAGE_TITLE'] = [
		t("Plugins") => '?menu=admin&action=plugins',
		t("Font Awesome Admin") => '?_pluginAction=fontAwesomeAdmin_adminDashboard',
		t("Help"),
	];

	$content = '';

	// Plugin navigation
	$content .= fontAwesomeAdmin_getPluginNav('help');

	// Overview Section
	$content .= '<div class="separator"><div>' . t('Overview') . '</div></div>';

	$content .= '<p>' . t('Replace the default Font Awesome CSS library with your custom Font Awesome kit. This allows you to use Font Awesome Pro icons, customize which icon styles are loaded, and optimize page load times.') . '</p>';
	$content .= '<p><strong>' . t('Features:') . '</strong></p>';
	$content .= '<ul>';
	$content .= '<li><strong>' . t('Admin Interface') . '</strong> - ' . t('Configure everything through the CMS admin, no code editing required') . '</li>';
	$content .= '<li><strong>' . t('Kit URL Settings') . '</strong> - ' . t('Enter your Font Awesome kit URL in the settings page') . '</li>';
	$content .= '<li><strong>' . t('Enable/Disable Toggle') . '</strong> - ' . t('Turn the plugin on or off without removing it') . '</li>';
	$content .= '<li><strong>' . t('URL Validation') . '</strong> - ' . t('Validates kit URL format before saving') . '</li>';
	$content .= '<li><strong>' . t('Status Dashboard') . '</strong> - ' . t('View current configuration and plugin status at a glance') . '</li>';
	$content .= '</ul>';

	// Requirements Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Requirements') . '</div></div>';

	$content .= '<ul>';
	$content .= '<li>' . t('CMS Builder v3.65 or higher') . '</li>';
	$content .= '<li>' . t('PHP 8.0 or higher') . '</li>';
	$content .= '<li>' . t('A Font Awesome account (free or Pro)') . '</li>';
	$content .= '</ul>';

	// Installation Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Installation') . '</div></div>';

	$content .= '<ol>';
	$content .= '<li>' . t('Download and extract the plugin to your CMS Builder plugins directory:') . '<br><code>/path/to/cmsb/plugins/fontAwesomeAdmin/</code></li>';
	$content .= '<li>' . t('Copy the menu schema file to enable the admin menu entry:') . '<br><code>cp fontawesomeadmin_menu.schema.php /path/to/cmsb/data/schema/fontawesomeadmin.schema.php</code></li>';
	$content .= '<li>' . t('Log into CMS Builder admin and navigate to') . ' <strong>' . t('Font Awesome Admin') . '</strong> ' . t('in the sidebar') . '</li>';
	$content .= '<li>' . t('Configure your kit URL in the Settings page') . '</li>';
	$content .= '<li>' . t('Enable the plugin and save') . '</li>';
	$content .= '</ol>';

	// Getting Your Kit URL Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Getting Your Kit URL') . '</div></div>';

	$content .= '<ol>';
	$content .= '<li>' . t('Go to') . ' <a href="https://fontawesome.com/kits" target="_blank" rel="noopener">fontawesome.com/kits <span class="sr-only">' . t('(opens in new tab)') . '</span></a></li>';
	$content .= '<li>' . t('Sign in or create a free Font Awesome account') . '</li>';
	$content .= '<li>' . t('Create a new kit or select an existing one') . '</li>';
	$content .= '<li>' . t('In your kit settings, find the embed code') . '</li>';
	$content .= '<li>' . t('Copy just the URL (looks like:') . ' <code>https://kit.fontawesome.com/YOURCODE.js</code>)</li>';
	$content .= '<li>' . t('Paste this URL in the plugin settings') . '</li>';
	$content .= '</ol>';

	// How It Works Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('How It Works') . '</div></div>';

	$content .= '<p>' . t('When enabled, this plugin intercepts the Font Awesome CSS files that CMS Builder normally loads and replaces them with your custom kit script. Specifically:') . '</p>';
	$content .= '<ul>';
	$content .= '<li>' . t('Replaces') . ' <code>font-awesome/X.X.X/all.min.css</code> ' . t('with your kit script') . '</li>';
	$content .= '<li>' . t('Removes') . ' <code>font-awesome/X.X.X/v4-shims.min.css</code> ' . t('(your kit handles compatibility)') . '</li>';
	$content .= '</ul>';
	$content .= '<p>' . t('This gives you full control over which Font Awesome styles and features are loaded on your site.') . '</p>';

	// Benefits Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Benefits of Using a Kit') . '</div></div>';

	$content .= '<div class="table-responsive">';
	$content .= '<table class="table table-hover">';
	$content .= '<thead><tr><th>' . t('Benefit') . '</th><th>' . t('Description') . '</th></tr></thead>';
	$content .= '<tbody>';
	$content .= '<tr><td><strong>' . t('Font Awesome Pro Access') . '</strong></td><td>' . t('If you have a Font Awesome Pro subscription, you can use Pro icons by enabling them in your kit settings.') . '</td></tr>';
	$content .= '<tr><td><strong>' . t('Performance Optimization') . '</strong></td><td>' . t('Kits can be configured to load only the icon styles you need (solid, regular, light, duotone, etc.), reducing page load times.') . '</td></tr>';
	$content .= '<tr><td><strong>' . t('Auto-Updates') . '</strong></td><td>' . t('Your kit automatically stays up to date with the latest Font Awesome releases.') . '</td></tr>';
	$content .= '<tr><td><strong>' . t('Custom Icon Uploads') . '</strong></td><td>' . t('Pro users can upload custom SVG icons to their kit for use alongside Font Awesome icons.') . '</td></tr>';
	$content .= '<tr><td><strong>' . t('Subsetting') . '</strong></td><td>' . t('Load only the specific icons you use on your site for maximum performance.') . '</td></tr>';
	$content .= '</tbody></table>';
	$content .= '</div>';

	// Troubleshooting Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Troubleshooting') . '</div></div>';

	$content .= '<h4>' . t('Icons not displaying correctly') . '</h4>';
	$content .= '<ol>';
	$content .= '<li>' . t('Verify your kit URL is correct in the settings') . '</li>';
	$content .= '<li>' . t('Check that the plugin is enabled') . '</li>';
	$content .= '<li>' . t('Clear your browser cache') . '</li>';
	$content .= '<li>' . t('Check your kit settings on fontawesome.com to ensure the icon styles you need are enabled') . '</li>';
	$content .= '</ol>';

	$content .= '<h4>' . t('Plugin not appearing in admin menu') . '</h4>';
	$content .= '<ol>';
	$content .= '<li>' . t('Ensure the menu schema file was copied to') . ' <code>/data/schema/fontawesomeadmin.schema.php</code></li>';
	$content .= '<li>' . t('Clear CMS Builder\'s cache') . '</li>';
	$content .= '<li>' . t('Log out and log back in') . '</li>';
	$content .= '</ol>';

	$content .= '<h4>' . t('Settings not saving') . '</h4>';
	$content .= '<ol>';
	$content .= '<li>' . t('Check file permissions on the plugin directory') . '</li>';
	$content .= '<li>' . t('Ensure PHP can write to the plugin folder') . '</li>';
	$content .= '<li>' . t('Try running the reset tool:') . ' <code>php reset_installation.php</code></li>';
	$content .= '</ol>';

	// Version Info Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Version Information') . '</div></div>';

	$content .= '<p><strong>' . t('Version:') . '</strong> ' . htmlencode($GLOBALS['FONTAWESOMEADMIN_VERSION']) . '</p>';
	$content .= '<p><strong>' . t('Author:') . '</strong> <a href="https://www.sagentic.com" target="_blank" rel="noopener">Sagentic Web Design <span class="sr-only">' . t('(opens in new tab)') . '</span></a></p>';

	// Support Section
	$content .= '<div class="separator" style="margin-top:20px"><div>' . t('Support') . '</div></div>';

	$content .= '<p>' . t('For CMS Builder support, visit the') . ' <a href="https://www.interactivetools.com/forum/" target="_blank" rel="noopener">' . t('Interactive Tools Forum') . ' <span class="sr-only">' . t('(opens in new tab)') . '</span></a>.</p>';
	$content .= '<p>' . t('For Font Awesome support, visit') . ' <a href="https://fontawesome.com/support" target="_blank" rel="noopener">' . t('Font Awesome Support') . ' <span class="sr-only">' . t('(opens in new tab)') . '</span></a>.</p>';

	$adminUI['CONTENT'] = $content;
	adminUI($adminUI);
}
