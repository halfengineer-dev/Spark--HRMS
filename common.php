<?php
date_default_timezone_set('Asia/Kolkata');
define('PROJECT_ID', 'promis-one');
define('PROJECT_NAME', 'ProMIS.ONE');

//defined( 'YII_ENV' ) or define ( 'YII_ENV', 'prod' );
defined('YII_ENV') or define('YII_ENV', 'dev');

if (YII_ENV == 'dev') {
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    define('YII_TEST', true);
    // remove the following lines when in production mode
    defined('YII_DEBUG') or define('YII_DEBUG', true);
    defined('FILE_MODE') or define('FILE_MODE', 0777);
}
// define('ENABLE_LDAP', true);
// defined ( 'DRYRUN' ) or define ( 'DRYRUN', true );
defined('FILE_MODE') or define('FILE_MODE', 0755);
if (isset($_COOKIE['codeception'])) {
    define('YII_TEST', true);
}

// db config path setting
defined('UPLOAD_PATH') or define('UPLOAD_PATH', dirname(__FILE__) . '/protected/uploads/');

// create directories if required
if (! file_exists(UPLOAD_PATH))
    @mkdir(UPLOAD_PATH, FILE_MODE, true);
if (! file_exists(dirname(__FILE__) . '/assets'))
    @mkdir(dirname(__FILE__) . '/assets', FILE_MODE, true);
if (file_exists(dirname(__FILE__) . '/protected/runtime'))
    @chmod(dirname(__FILE__) . '/protected/runtime', FILE_MODE);

defined('DB_CONFIG_PATH') or define('DB_CONFIG_PATH', dirname(__FILE__) . '/protected/config/');
defined('DB_CONFIG_FILE_PATH') or define('DB_CONFIG_FILE_PATH', DB_CONFIG_PATH . 'db-' . YII_ENV . '.php');
defined('MAILER_CONFIG_FILE_PATH') or define('MAILER_CONFIG_FILE_PATH', DB_CONFIG_PATH . 'mailer-' . YII_ENV . '.php');
defined('DB_BACKUP_FILE_PATH') or define('DB_BACKUP_FILE_PATH', dirname(__FILE__) . '/protected/db/');

defined('VENDOR_PATH') or define('VENDOR_PATH', __DIR__ . '/vendor/');
