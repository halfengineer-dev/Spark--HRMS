<?php
namespace app\modules\qa\commands;

use app\modules\qa\models\Request;
use yii\base\Exception;
use yii\console\Controller;

class RequestController extends Controller
{

    const MAX_ATTEMPTS = 5;

    /**
     * Sync request
     */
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

   }

