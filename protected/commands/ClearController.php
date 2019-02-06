<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\helpers\FileHelper;

class ClearController extends Controller
{

    public static function log($string)
    {
        echo $string . PHP_EOL;
    }

    public function actionIndex()
    {
        $this->actionRuntime();
        $this->actionAsset();
    }

    public static function actionRuntime($delete = false)
    {
        $dir = Yii::getAlias('@runtime');
        if (is_dir($dir)) {
            if ($delete) {
                FileHelper::removeDirectory($dir);
                return;
            }
            
            $objects = scandir($dir);
            
            $objects = FileHelper::findFiles($dir);
            foreach ($objects as $object) {
                if (! unlink($object)) {
                    self::log('Unlink Error:' . $object);
                }
            }
            reset($objects);
            
            self::log('Runtime cleaned');
        }
    }

    public function actionAsset()
    {
        $assetsDirs = glob(DB_CONFIG_PATH . '/../../assets/*', GLOB_ONLYDIR);
        foreach ($assetsDirs as $dir) {
            
            FileHelper::removeDirectory($dir);
        }
        self::log('Assets cleaned');
    }

    public function actionDb()
    {
        if (YII_ENV == 'prod')
            return;
        $tables = [
            'tbl_comment',
            'tbl_file',
            'tbl_feed',
            'tbl_link',
            'tbl_channel'
        ];
        \Yii::$app->db->createCommand()
            ->checkIntegrity(false)
            ->execute();
        
        foreach ($tables as $table) {
            self::log("Cleaning " . $table);
            \Yii::$app->db->createCommand()
                ->truncateTable($table)
                ->execute();
        }
        \Yii::$app->db->createCommand()
            ->checkIntegrity(true)
            ->execute();
        
        FileHelper::removeDirectory(UPLOAD_PATH);
    }
}

