<?php
namespace app\modules\finance\commands;

use app\modules\finance\models\Currency;
use yii\base\Exception;
use yii\console\Controller;

class CurrencyController extends Controller
{

    public function actionSync($reset = false)
    {
        Currency::log("Sync ");

        if (date('d') == '01') {
            try {
                Currency::sync();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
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

