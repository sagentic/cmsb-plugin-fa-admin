# Font Awesome Admin Plugin for CMS Builder

> **Note:** This plugin only works with CMS Builder, available for download at https://www.interactivetools.com/download/

Replace the default Font Awesome CSS library with your custom Font Awesome kit. This allows you to use Font Awesome Pro icons, customize which icon styles are loaded, and optimize page load times.

## Features

- **Admin Interface** - Configure everything through the CMS admin, no code editing required
- **Kit URL Settings** - Enter your Font Awesome kit URL in the settings page
- **Enable/Disable Toggle** - Turn the plugin on or off without removing it
- **URL Validation** - Validates kit URL format before saving
- **Status Dashboard** - View current configuration and plugin status at a glance
- **Help Documentation** - Built-in help page with setup instructions

## Requirements

- CMS Builder 3.84 or higher (CMS Builder 4.0 supported)
- PHP 8.0 or higher
- A Font Awesome account (free or Pro)

## Installation

1. Download and extract the plugin to your CMS Builder plugins directory:
   ```
   /path/to/cmsb/plugins/fontAwesomeAdmin/
   ```

2. Copy the menu schema file to enable the admin menu entry:
   ```bash
   cp fontawesomeadmin_menu.schema.php /path/to/cmsb/data/schema/fontawesomeadmin.schema.php
   ```

3. Log into CMS Builder admin and navigate to **Font Awesome Admin** in the sidebar

4. Configure your kit URL in the Settings page

5. Enable the plugin and save

## Getting Your Kit URL

1. Go to [fontawesome.com/kits](https://fontawesome.com/kits)
2. Sign in or create a free Font Awesome account
3. Create a new kit or select an existing one
4. In your kit settings, find the embed code
5. Copy just the URL (looks like: `https://kit.fontawesome.com/YOURCODE.js`)
6. Paste this URL in the plugin settings

## How It Works

When enabled, this plugin intercepts the Font Awesome CSS files that CMS Builder normally loads and replaces them with your custom kit script. Specifically:

- Replaces `font-awesome/X.X.X/all.min.css` with your kit script
- Removes `font-awesome/X.X.X/v4-shims.min.css` (your kit handles compatibility)

This gives you full control over which Font Awesome styles and features are loaded on your site.

## Benefits of Using a Kit

### Font Awesome Pro Access
If you have a Font Awesome Pro subscription, you can use Pro icons by enabling them in your kit settings.

### Performance Optimization
Kits can be configured to load only the icon styles you need (solid, regular, light, duotone, etc.), reducing page load times.

### Auto-Updates
Your kit automatically stays up to date with the latest Font Awesome releases.

### Custom Icon Uploads
Pro users can upload custom SVG icons to their kit for use alongside Font Awesome icons.

### Subsetting
Load only the specific icons you use on your site for maximum performance.

## File Structure

```
fontAwesomeAdmin/
├── fontAwesomeAdmin.php           # Main plugin file
├── fontAwesomeAdmin_admin.php     # Admin interface pages
├── fontAwesomeAdmin_functions.php # Helper functions
├── fontAwesomeAdmin_settings.json # Settings (auto-created)
├── fontawesomeadmin_menu.schema.php # Menu entry schema
├── reset_installation.php         # Reset tool
├── LICENSE                        # MIT License
├── CHANGELOG.md                   # Version history
├── README.md                      # This file
└── QUICK_START.md                 # Quick installation guide
```

## Troubleshooting

### Icons not displaying correctly

1. Verify your kit URL is correct in the settings
2. Check that the plugin is enabled
3. Clear your browser cache
4. Check your kit settings on fontawesome.com to ensure the icon styles you need are enabled

### Plugin not appearing in admin menu

1. Ensure the menu schema file was copied to `/data/schema/fontawesomeadmin.schema.php`
2. Clear CMS Builder's cache
3. Log out and log back in

### Settings not saving

1. Check file permissions on the plugin directory
2. Ensure PHP can write to the plugin folder
3. Try running the reset tool: `php reset_installation.php`

## Reset Installation

If you need to reset the plugin to default settings:

```bash
cd /path/to/cmsb/plugins/fontAwesomeAdmin/
php reset_installation.php
```

This will backup your current settings and delete the settings file, allowing you to start fresh.

## Support

For CMS Builder support, visit the [Interactive Tools Forum](https://www.interactivetools.com/forum/).

For Font Awesome support, visit [Font Awesome Support](https://fontawesome.com/support).

## License

This plugin is released under the MIT License. See the [LICENSE](LICENSE) file for details.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history and changes.

## Credits

- **Author:** Sagentic Web Design
- **Website:** [https://www.sagentic.com](https://www.sagentic.com)
- **CMS Builder:** [Interactive Tools](https://www.interactivetools.com)
- **Font Awesome:** [fontawesome.com](https://fontawesome.com)
