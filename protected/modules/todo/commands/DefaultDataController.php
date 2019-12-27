<?php
namespace app\modules\todo\commands;

use app\components\TConsoleController;
use app\modules\todo\models\Category;

class DefaultDataController extends TConsoleController
{

    public function actionIndex()
    {
        self::log('data');
        Category::addData([
            [
                'title' => 'Daily'
            ],
            [
                'title' => 'Weekly'
            ],
            [
                'title' => 'Monthly'
            ]
        ]);
        self::log('dataEnd');
    }

}