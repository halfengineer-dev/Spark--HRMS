<?php
namespace app\modules\qa\commands;

use app\modules\emailreader\models\Email;
use app\modules\emailreader\models\EmailAccount;
use yii\base\Exception;
use yii\console\Controller;
use app\models\EmailQueue;
use app\modules\qa\models\Request;

class RequestController extends Controller
{

    const MAX_ATTEMPTS = 5;



    public function actionSync($reset = false)
    {
        Request::log("Sync request");
        $accounts = Request::find()->where([
            'state_id' => Request::STATE_INREVIEW
        ])
            ->limit(1)
            ->orderBy('updated_on asc')
            ->all();
        
        foreach ($accounts as $account) {
            Request::log("Syncing request :" . $account);
            try {
                $done = $account->sync($reset);
                if (! $done)
                    $account->sync(true);
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }


    public function actionClean()
    {
        $query = Request::find()->where([
            'state_id' => Request::STATE_FILTERED
            // 'answered' => 0
        ])
            ->andWhere([
            '<',
            'created_on',
            date('Y-m-d H:i:s', strtotime("-1 year"))
        ])
            ->orderBy('id asc');
        Request::log("Cleaning up emails : " . $query->count());
        foreach ($query->each() as $email) {
            Request::log("Deleting  email :" . $email->id . ' - ' . $email);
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
        $query = Request::find();
        
        foreach ($query->batch() as $models) {
            foreach ($models as $model) {
                Request::log('Deleting :' . $model->id);
                $model->delete();
            }
        }
        if ($truncate) {
            Request::truncate();
        }
        return 0;
    }
}

