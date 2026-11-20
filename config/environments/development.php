<?php
/**
 * Development environment overrides.
 *
 * Applies to local dev, Pantheon's `dev` env, and any multidev branch — i.e.
 * anywhere that isn't `test` or `live`.
 */

use Env\Env;
use Roots\WPConfig\Config;

Config::define('WP_DEBUG', Env::get('WP_DEBUG') ?? true);
Config::define('WP_DEBUG_LOG', true);
Config::define('WP_DEBUG_DISPLAY', false);
Config::define('SCRIPT_DEBUG', Env::get('SCRIPT_DEBUG') ?? false);
Config::define('SAVEQUERIES', false);

if (Env::get('IS_LOCAL')) {
    Config::define('IS_LOCAL', true);
}

/**
 * Block plugin/theme installs, updates and deletions on Pantheon dev and
 * multidevs, as staging.php and production.php already do on test and live.
 * (The code editors are off everywhere via DISALLOW_FILE_EDIT in application.php.)
 * Plugins are Composer-managed, and anything an admin changed on dev in SFTP
 * mode would be committed and pushed back to GitHub by Quicksilver pushback.
 * Lando sets PANTHEON_ENVIRONMENT to 'lando', so local stays unrestricted.
 */
$pantheon_env_name = $_ENV['PANTHEON_ENVIRONMENT'] ?? null;
if ($pantheon_env_name && $pantheon_env_name !== 'lando') {
    Config::define('DISALLOW_FILE_MODS', true);
}
