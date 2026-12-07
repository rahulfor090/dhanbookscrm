<?php

defined('BASEPATH') or exit('No direct script access allowed');
/*
* --------------------------------------------------------------------------
* Base Site URL
* --------------------------------------------------------------------------
*
* URL to your CodeIgniter root. Typically this will be your base URL,
* WITH a trailing slash:
*
*   http://example.com/
*
* If this is not set then CodeIgniter will try guess the protocol, domain
* and path to your installation. However, you should always configure this
* explicitly and never rely on auto-guessing, especially in production
* environments.
*
*/
if (!defined('APP_BASE_URL_DEFAULT')) {
    if (isset($_SERVER['HTTP_HOST']) && in_array(strtolower($_SERVER['HTTP_HOST']), ['localhost', '127.0.0.1', '::1'], true)) {
        $_db_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $_db_dir = isset($_SERVER['SCRIPT_NAME']) ? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') : '/dhanbooks';
        define('APP_BASE_URL_DEFAULT', $_db_scheme . '://' . $_SERVER['HTTP_HOST'] . ($_db_dir !== '' ? $_db_dir : '') . '/');
    } else {
        // Live production domain (keep trailing slash for Perfex CRM & Perfex SaaS subdomain detection)
        define('APP_BASE_URL_DEFAULT', 'https://dhanbooks.com/');
    }
}

/*
* --------------------------------------------------------------------------
* Encryption Key
* IMPORTANT: Do not change this ever!
* --------------------------------------------------------------------------
*
* If you use the Encryption class, you must set an encryption key.
* See the user guide for more info.
*
* http://codeigniter.com/user_guide/libraries/encryption.html
*
* Auto added on install
*/
defined('APP_ENC_KEY') or define('APP_ENC_KEY', '6c4d3b0b4f2c1932775f2e04b1f31f1b');

/**
 * Database Credentials
 * The hostname of your database server
 */
defined('APP_DB_HOSTNAME_DEFAULT') or define('APP_DB_HOSTNAME_DEFAULT', 'localhost');

/**
 * The username used to connect to the database
 */
defined('APP_DB_USERNAME_DEFAULT') or define('APP_DB_USERNAME_DEFAULT', 'root');

/**
 * The password used to connect to the database
 */
defined('APP_DB_PASSWORD_DEFAULT') or define('APP_DB_PASSWORD_DEFAULT', '');

/**
 * The name of the database you want to connect to
 */
defined('APP_DB_NAME_DEFAULT') or define('APP_DB_NAME_DEFAULT', 'perfex_new');

/**
 * @since  2.3.0
 * Database charset
 */
defined('APP_DB_CHARSET') or define('APP_DB_CHARSET', 'utf8mb4');

/**
 * @since  2.3.0
 * Database collation
 */
defined('APP_DB_COLLATION') or define('APP_DB_COLLATION', 'utf8mb4_unicode_ci');

/**
 *
 * Session handler driver
 * By default the database driver will be used.
 *
 * For files session use this config:
 * define('SESS_DRIVER', 'files');
 * define('SESS_SAVE_PATH', NULL);
 * In case you are having problem with the SESS_SAVE_PATH consult with your hosting provider to set "session.save_path" value to php.ini
 *
 */
defined('SESS_DRIVER') or define('SESS_DRIVER', 'database');
defined('SESS_SAVE_PATH') or define('SESS_SAVE_PATH', 'sessions');
defined('APP_SESSION_COOKIE_SAME_SITE_DEFAULT') or define('APP_SESSION_COOKIE_SAME_SITE_DEFAULT', 'Lax');

/**
 * Enables CSRF Protection
 */
defined('APP_CSRF_PROTECTION') or define('APP_CSRF_PROTECTION', true);//perfex-saas:start:app-config.php
//dont remove/change above line
require_once(FCPATH.'modules/perfex_saas/config/app-config.php');
//dont remove/change below line
//perfex-saas:end:app-config.php