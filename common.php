<?php
date_default_timezone_set('Asia/Kolkata');

define('PROJECT_ID', 'promis_one');
define('PROJECT_NAME', 'ProMIS.ONE');

// define('ENABLE_LDAP', true);
// defined ( 'DRYRUN' ) or define ( 'DRYRUN', true );

defined( 'YII_ENV' ) or define ( 'YII_ENV', 'prod' );
defined('YII_ENV') or define('YII_ENV', 'dev');

if (YII_ENV == 'dev') {
    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    // remove the following lines when in production mode
    defined('YII_DEBUG') or define('YII_DEBUG', true);
    defined('FILE_MODE') or define('FILE_MODE', 0777);
}

defined('FILE_MODE') or define('FILE_MODE', 0755);
if (isset($_COOKIE['codeception'])) {
    define('YII_TEST', true);
}
defined('BASE_PATH') or define('BASE_PATH', dirname(__FILE__) . '/protected');
defined('PROTECTED_PATH') or define('PROTECTED_PATH', dirname(__FILE__) . '/protected');

// db config path setting
defined('UPLOAD_PATH') or define('UPLOAD_PATH', BASE_PATH . '/uploads/');
defined('DB_CONFIG_PATH') or define('DB_CONFIG_PATH', BASE_PATH . '/config/');
defined('DB_BACKUP_FILE_PATH') or define('DB_BACKUP_FILE_PATH', BASE_PATH . '/db/');
define('RUNTIME_PATH', BASE_PATH . '/runtime');
defined('DB_CONFIG_FILE_PATH') or define('DB_CONFIG_FILE_PATH', DB_CONFIG_PATH . 'db-' . YII_ENV . '.php');
defined('MAILER_CONFIG_FILE_PATH') or define('MAILER_CONFIG_FILE_PATH', DB_CONFIG_PATH . 'mailer-' . YII_ENV . '.php');

defined('VENDOR_PATH') or define('VENDOR_PATH', __DIR__ . '/vendor/');
defined('TMP_PATH') or define('TMP_PATH', sys_get_temp_dir());

// create directories if required
if (! is_dir(UPLOAD_PATH))
    @mkdir(UPLOAD_PATH, FILE_MODE, true);
if (! is_dir(DB_CONFIG_PATH))
    @mkdir(DB_CONFIG_PATH);
if (! is_dir(DB_BACKUP_FILE_PATH))
    @mkdir(DB_BACKUP_FILE_PATH);
if (! is_dir(RUNTIME_PATH))
    @mkdir(RUNTIME_PATH);
if (! is_dir(dirname(__FILE__) . '/assets'))
    @mkdir(dirname(__FILE__) . '/assets', FILE_MODE, true);
if (is_dir(dirname(__FILE__) . '/protected/runtime'))
    @chmod(dirname(__FILE__) . '/protected/runtime', FILE_MODE);

