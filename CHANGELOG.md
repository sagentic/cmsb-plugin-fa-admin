# Changelog

All notable changes to the Font Awesome Admin plugin will be documented in this file.

## Version 1.01 (2026-12-11)

### CMS Builder 4.0

-   Read-only pages (dashboard, lists, forms, help) are registered with `allowGetWithParams`, so links and bookmarks to them open again under CMS Builder 4.0 instead of showing its "Run this plugin action?" page
-   The menu link uses `_url` (CMS Builder 4.0)
-   Works on CMS Builder 3.84 and 4.0

## Version 1.0 (2026-01-09)

-   Initial release
-   Basic Font Awesome CSS to kit replacement
-   Hardcoded kit URL in plugin file
-   Full admin interface with Dashboard, Settings, and Help pages
-   Navigation menu for seamless page switching
-   Settings-based configuration (no code editing required)
-   Kit URL validation with helpful error messages
-   CSRF protection on all form submissions
-   Enable/disable toggle without removing plugin
-   Status dashboard with configuration overview
-   Help page with inline documentation
-   Reset installation tool for troubleshooting
-   Comprehensive documentation (README, QUICK_START)
-   MIT License for community distribution
-   ARIA accessibility labels throughout
-   CSRF token verification on settings save
-   Input validation on kit URL format
-   Output escaping with htmlencode()
