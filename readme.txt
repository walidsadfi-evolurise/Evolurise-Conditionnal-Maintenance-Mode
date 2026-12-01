=== Conditional Maintenance Mode for WordPress ===
Contributors: evolurise
Tags: maintenance mode, user roles, custom message
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

This plugin allows the administrator to enable or disable maintenance mode for selected user roles and customize the maintenance message.

== Description ==

The Conditional Maintenance Mode for WordPress plugin allows the administrator to enable or disable maintenance mode for selected user roles. The administrator can also customize the maintenance message that will be displayed to users who do not have the necessary roles.

This plugin is useful when you are performing updates or maintenance on your website and want to limit access to certain users while you work.

Visitors in the selected roles get either your message, served with an HTTP 503 status and a Retry-After header so search engines treat the outage as temporary, or a maintenance page of your choice.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to the 'Maintenance Mode' settings page in the WordPress admin area to configure the plugin.
4. Configure the plugin options and save the changes.

== Frequently Asked Questions ==

= How do I enable maintenance mode? =

To enable maintenance mode, go to the 'Maintenance Mode' settings page in the WordPress admin area and select 'On' from the 'Activate the maintenance mode' dropdown.

= How do I select the user roles that can access the website while maintenance mode is active? =

To select the user roles that can access the website while maintenance mode is active, go to the 'Maintenance Mode' settings page in the WordPress admin area and select the desired roles from the 'User Roles' checkbox.

= How do I customize the maintenance message? =

To customize the maintenance message, go to the 'Maintenance Mode' settings page in the WordPress admin area and enter your desired message in the 'Maintenance Message' field.

== Screenshots ==
1. Maintenance Mode settings page
2. Maintenance message displayed to users without the necessary roles

== Changelog ==
= 2.1.0 =
* Fix: the WordPress dashboard showed a critical error on PHP 8 (a hook pointed to a function that does not exist).
* Fix: the maintenance message is now served with HTTP 503 and a Retry-After header instead of HTTP 500, so search engines do not treat the site as broken.
* Fix: users with several roles are matched on all of their roles, not only the first one.
* Settings are sanitized when saved.
* Translations: the text domain now matches the plugin slug, so the plugin can be translated on translate.wordpress.org.
* Tested up to WordPress 7.1.

= 2.0.0 =
* Major update: Complete security hardening
* Security fix: Added nonce verification to prevent CSRF attacks (CVE-2025-12586)
* New feature: Added maintenance page redirect option
* Enhancement: Added guest/unauthenticated user option
* Improvement: Better error handling and security practices
* UI: Removed logo from settings page

= 1.0.1 =
* Security fix: Added nonce verification to prevent CSRF attacks (CVE-2025-12586)
* Added maintenance page redirect feature
* Added guest/unauthenticated user option
* Improved error handling and security

= 1.0 =
* Initial release

== Upgrade Notice ==

= 2.1.0 =
Fixes a critical error on the WordPress dashboard with PHP 8. Update recommended.
