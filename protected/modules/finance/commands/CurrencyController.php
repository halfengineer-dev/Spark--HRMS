<?php
namespace app\modules\finance\commands;

use app\modules\finance\models\Currency;
use yii\base\Exception;
use app\components\TConsoleController;

class CurrencyController extends TConsoleController
{

    public $force = false;

    public function options($actionID)
    {
        return [
            'force'
        ];
    }

    public function optionAliases()
    {
        return [
            'f' => 'force'
        ];
    }

    public function actionSync($reset = false)
    {
        self::log(__FUNCTION__ . 'Sync Currency');
        self::log("Sync ");

        if ($this->force || date('d') == '01') {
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
        self::log(__FUNCTION__ . 'Clear Currency');
        $query = Currency::find();

        foreach ($query->batch() as $models) {
            foreach ($models as $model) {
                self::log('Deleting :' . $model->id);
                $model->delete();
            }
        }
        if ($truncate) {
            Currency::truncate();
        }
        return 0;
    }
}

