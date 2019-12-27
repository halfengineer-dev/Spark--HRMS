<?php

/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\todo\widgets;

use app\components\TBaseWidget;
use app\modules\todo\models\Task;
use app\modules\todo\assets\TodoAssets;

/**
 * This is just an example.
 */
class TodoFormListWidget extends TBaseWidget
{

    public $page;
    
    public function init()
    {
        parent::init();
        TodoAssets::register(\Yii::$app->getView());
    }

    public function run()
    {
        $model = new Task();
        $task = Task::find()->where([
            'created_by_id' => \Yii::$app->user->id
        ])
            ->limit($this->page)
            ->orderBy([
            'id' => SORT_DESC
        ])
            ->all();

        return $this->render('todo-list', [
            'model' => $model,
            'task' => $task
        ]);
    }
}
