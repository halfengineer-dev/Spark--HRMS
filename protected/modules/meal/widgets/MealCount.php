<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\meal\widgets;

use app\components\TBaseWidget;
use app\modules\meal\models\Consumer;
use app\modules\meal\models\Record;

class MealCount extends TBaseWidget
{

    public function renderHtml()
    {
        $data = Consumer::today();
        $active_meal = Record::getCurrent();
        if (! $active_meal) {
            return;
        }
        return $this->render('meal-count', [
            'meal' => $active_meal,
            'data' => $data
        ]);
    }
}
