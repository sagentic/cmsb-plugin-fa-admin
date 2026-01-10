<?php
/**
 * Reset Installation Script for Font Awesome Admin
 *
 * Run from command line: php reset_installation.php
 *
 * This script will:
 * - Backup current settings
 * - Delete settings file to restore defaults
 */

// Prevent direct web access
if (php_sapi_name() !== 'cli') {
	die('This script must be run from the command line.');
}

echo "Font Awesome Admin - Reset Installation\n";
echo "=======================================\n\n";

// Backup and delete current settings
$settingsFile = __DIR__ . '/fontAwesomeAdmin_settings.json';

if (file_exists($settingsFile)) {
	$backupFile = __DIR__ . '/fontAwesomeAdmin_settings_backup_' . date('Y-m-d_His') . '.json';
	if (copy($settingsFile, $backupFile)) {
		echo "✓ Settings backed up to: " . basename($backupFile) . "\n";
	} else {
		echo "✗ Failed to backup settings\n";
	}

	if (unlink($settingsFile)) {
		echo "✓ Settings file deleted\n";
	} else {
		echo "✗ Failed to delete settings file\n";
	}
} else {
	echo "• No settings file found (already at defaults)\n";
}

echo "\n✓ Reset complete!\n";
echo "\nNext steps:\n";
echo "1. Access the plugin in CMS admin\n";
echo "2. Configure your Font Awesome kit URL\n";
echo "3. Enable the plugin\n";
