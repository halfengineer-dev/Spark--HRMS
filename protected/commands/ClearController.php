<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\helpers\FileHelper;
use app\models\EmailQueue;
use app\models\File;
use yii\base\Exception;
use yii\helpers\StringHelper;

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
            'tbl_emailreader_email',
            'tbl_file',
            'tbl_project',
            'tbl_task',
            'tbl_project_milestone',
            'tbl_project_platform',
            'tbl_project_team',
            'tbl_project_invitation',
            'tbl_project_invoice',
            'tbl_project_status',
            
            'tbl_shadow',
            'tbl_email_queue',
            'tbl_log',
            'tbl_login_history',
            'tbl_notice',
            'tbl_message',
            'tbl_feed'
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

    public function actionEmailQueue()
    {
        $query = EmailQueue::find()->where([
            'state_id' => EmailQueue::STATE_SENT
        ])
            ->andWhere([
            '<',
            'date_sent',
            date('Y-m-d H:i:s', strtotime("-1 year"))
        ])
            ->orderBy('id asc');
        
        EmailQueue::log("Cleaning up emails : " . $query->count());
        foreach ($query->each() as $email) {
            EmailQueue::log("Deleting  email :" . $email->id . ' - ' . $email);
            try {
                $email->delete();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    public function actionFiles($id = 0, $limit = 0)
    {
        $query = File::find()->where([
            '>',
            'id',
            $id
        ])->orderBy('id asc');
        
        if ($limit > 0) {
            $query->limit($limit);
        }
        File::log("Cleaning up files : " . $query->count());
        foreach ($query->each() as $file) {
            
            try {
                
                $file->rename();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }
}

