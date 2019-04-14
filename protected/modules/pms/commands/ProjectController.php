<?php
namespace app\modules\pms\commands;

use app\modules\emailreader\models\Email;
use app\modules\emailreader\models\EmailAccount;
use yii\base\Exception;
use yii\console\Controller;
use app\models\EmailQueue;

class ProjectController extends Controller
{

    const MAX_ATTEMPTS = 5;


    public function actionRead()
    {
        $query = Email::find()->where([
            'state_id' => Email::STATE_NEW
            // 'answered' => 0
        ])->orderBy('id asc');
        Email::log("Reading  emails All: " . $query->count());
        foreach ($query->each() as $email) {
            Email::log("Reading  email :" . $email->id . ' - ' . $email);
            try {
                $email->processFilterRules();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    public function actionClean()
    {
        $query = Email::find()->where([
            'state_id' => Email::STATE_FILTERED
            // 'answered' => 0
        ])
            ->andWhere([
            '<',
            'created_on',
            date('Y-m-d H:i:s', strtotime("-1 year"))
        ])
            ->orderBy('id asc');
        Email::log("Cleaning up emails : " . $query->count());
        foreach ($query->each() as $email) {
            Email::log("Deleting  email :" . $email->id . ' - ' . $email);
            try {
                $email->delete();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }



    public function actionClear($truncate = false)
    {
        $query = Email::find();
        
        foreach ($query->batch() as $models) {
            foreach ($models as $model) {
                Email::log('Deleting :' . $model->id);
                $model->delete();
            }
        }
        if ($truncate) {
            Email::truncate();
        }
        return 0;
    }
}

