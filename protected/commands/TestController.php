<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use yii\console\Controller;

class TestController extends Controller
{

    private $models = [
       
        'app\modules\blog\models\Category',
        'app\modules\blog\models\Post',
        'app\modules\feature\models\Feature',
        'app\modules\feature\models\Feature',
        'app\modules\feature\models\Feature',
    ];

    public static function log($string)
    {
        echo $string . PHP_EOL;
    }

    public function actionIndex()
    {
        $this->actionClean();
        $this->actionData();
    }

    /**
     * Remove table
     */
    public function actionClean()
    {
        foreach ($this->models as $model) {
            self::log("adding " . $model);
            if (method_exists($model, 'truncate')) {
                $model::truncate();
            }
        }
    }
    /**
     * Add data
     */
    public function actionData($count = 1)
    {
        foreach ($this->models as $model) {
            self::log("adding " . $model);
            if (method_exists($model, 'addTestData')) {
                $model::addTestData($count);
            }
        }
    }
}

