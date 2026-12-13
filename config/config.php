<?php
/**
 * ---------------------------------------------------------------------------
 * config/config.php
 * ---------------------------------------------------------------------------
 * General site settings in one place.
 * Every other PHP file loads this file first (through includes/bootstrap.php),
 * so changing a value here changes it everywhere on the site.
 */

// Show PHP errors while developing. Set to false when the site goes live.
define('DEBUG', true);

// Site name shown in the browser tab and the footer.
define('SITE_NAME', 'Yahia Saleh');

// The email address that receives messages from the contact form.
// TODO: replace with your real email.
define('OWNER_EMAIL', 'your.email@example.com');

// Folder where contact-form messages are saved as a CSV file.
// __DIR__ is the folder of this file (config), so we go up one level with "/..".
define('STORAGE_PATH', __DIR__ . '/../storage/messages');

// STATIC_SITE is true only when GitHub Actions builds the public copy of the
// site for GitHub Pages (see .github/workflows/deploy.yml). GitHub Pages can't
// run PHP, so in that copy the contact form opens the visitor's email app.
define('STATIC_SITE', getenv('STATIC_SITE') === '1');

// Error display follows the DEBUG setting above.
ini_set('display_errors', DEBUG ? '1' : '0');
error_reporting(DEBUG ? E_ALL : 0);
