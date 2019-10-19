<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\pms\models\Task;
use Yii;

/**
 * This is just an example.
 */
class TimerWidget extends TBaseWidget
{

    public $model;

    public $readOnly = true;

    public $time = 0;

    public function init()
    {
        parent::init();

        if ($this->model == null || ! ($this->model instanceof Task)) {
            // Throw Exception
        }

        if (in_array($this->model->state_id, [
            Task::STATE_NEW,
            Task::STATE_INPROGRESS
        ])) {
            $this->readOnly = false;
        }

        $this->time = $this->model->getActualTime();
        $this->visible = (Yii::$app->user->id == $this->model->assign_to_id);
    }

    // TODO:create widget according to workflow widget
    public function renderHtml()
    {
        if ($this->readOnly) {
            return $this->model->getActualTime();
        }
        // VarDumper::dump($this->time);exit;
        $work_time = $this->time;

        $class = ($this->model->actual_time > $this->model->estimated_time) ? 'btn btn-danger' : 'btn btn-primary';
        return $this->render('_view', [
            'model' => $this->model,
            'work_time' => $work_time,
            'timerClass' => $class
        ]);
    }
}
