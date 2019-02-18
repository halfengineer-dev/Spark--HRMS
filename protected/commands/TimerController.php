<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\Settings;
use app\models\Interview;
use app\models\OfferLetter;
use app\modules\backup\helpers\MysqlBackup;
use app\modules\massemailer\models\EmailQueue;
use Yii;
use yii\console\Controller;
use yii\helpers\FileHelper;

class TimerController extends Controller
{

    const MAX_ATTEMPTS = 5;

    public function log($string)
    {
        echo $string . PHP_EOL;
    }
    public function actionEmail()
    {
        $mails = EmailQueue::findActive(\app\models\EmailQueue::STATE_PENDING)->limit(50)
        ->orderBy('id asc')
        ->all();
        foreach ($mails as $mail) {
            $mail->sendNow();
        }
        return true;
    }
    public function actionExpire()
    {
        $interview = Interview::find()->where([
            'in',
            'state_id',
            [
                Interview::STATE_SCHEDULED,
                Interview::STATE_CONFIRMED
            ]
        ])->andFilterWhere([
            '<=',
            'when',
            date('Y-m-d')
        ]);
        
        foreach ($interview->each() as $interview) {
            $interview->state_id = Interview::STATE_EXPIRED;
            $interview->save();
        }
        
        return true;
    }

    public function actionTodayinterview()
    {
        $query = Interview::find()->where([
            'in',
            'state_id',
            [
                Interview::STATE_SCHEDULED,
                Interview::STATE_CONFIRMED
            ]
        ])
            ->andFilterWhere([
            '=',
            'DATE(`when`)',
            date('Y-m-d')
        ])
            ->all();
        $offers = OfferLetter::find()->where([
            'in',
            'state_id',
            [
                OfferLetter::STATE_ACCEPTED
            ]
        ])
            ->andFilterWhere([
            '=',
            'DATE(`joining_date`)',
            date('Y-m-d')
        ])
            ->all();
        
        /*
         * $html = $this->renderPartial('//interview/_email', [
         *
         * 'model' => $query,
         * 'offers' => $offers
         * ]);
         */
        $html = Yii::$app->view->renderFile('@app/mail/jihrm-schedule.php', [
            'model' => $query,
            'offers' => $offers
        ]);
        
        EmailQueue::add([
            'from'=> 'hr@toxsl.com',
            'to' => 'hr@toxsltech.com',
            'subject' => 'TMS Schedule',
            'html' => $html
        ]);
    }

    public function actionBackup()
    {
        $sql = new MysqlBackup();
        $settings = new Settings();
        $backup_interval = $settings->getValue('db_backup', '7');
        $last_backup = $settings->getValue('last_backup', '2017-10-10');
        $last_backup_time = strtotime($last_backup);
        $next_backup_time = strtotime("+" . $backup_interval . "days", $last_backup_time);
        $this->log(__FUNCTION__ . ":last_backup_time = $last_backup_time  and next_backup_time=$next_backup_time");
        if (time() >= $next_backup_time) {
            $settings->setValue('last_backup', date("Y-m-d H:i:s"));
            if (! $sql->startBackup()) {
                $this->log(__FUNCTION__ . ":Started");
            }
            $tables = $sql->getTables();
            foreach ($tables as $tableName) {
                $sql->getColumns($tableName);
            }
            foreach ($tables as $tableName) {
                $sql->getData($tableName);
            }
            
            $sqlFile = $sql->endBackup();
            $this->log(__FUNCTION__ . ":Finished : " . $sqlFile);
            return $sqlFile;
        }
    }
}

