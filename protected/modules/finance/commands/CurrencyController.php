<?php
namespace app\modules\pms\commands;


use yii\base\Exception;
use yii\console\Controller;
use app\models\EmailQueue;
use app\modules\pms\models\Currency;

class CurrencyController extends Controller
{

    const MAX_ATTEMPTS = 5;

    public function actionSync($reset = false)
    {
        Currency::log("Sync ");
        
        try {
            Currency::sync();
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }

    public function actionClear($truncate = false)
    {
        $query = Currency::find();
        
        foreach ($query->batch() as $models) {
            foreach ($models as $model) {
                Currency::log('Deleting :' . $model->id);
                $model->delete();
            }
        }
        if ($truncate) {
            Currency::truncate();
        }
        return 0;
    }
}

