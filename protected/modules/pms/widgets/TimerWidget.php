<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\pms\models\Task;
use app\components\helpers\TDeviceHelper;

/**
 * This is just an example.
 */
class TimerWidget extends TBaseWidget
{

    public $model;

    public $readOnly = true;

    public function init()
    {
        parent::init();

        if ($this->model == null || ! ($this->model instanceof Task)) {
            // Throw Exception
        }

        if (in_array($this->model->state_id, [
            Task::STATE_ASSIGNED,
            Task::STATE_INPROGRESS
        ]) && ($this->model->assign_to_id == \Yii::$app->user->id) && ! $this->model->hasTimerOverRun()) {
            $this->readOnly = false;
        }
        if (TDeviceHelper::isMobile()) {
            $this->readOnly = true;
        }
    }

    public function renderHtml()
    {
        $this->model->updateActualTime();

        if ($this->readOnly) {
            return \Yii::$app->formatter->asHours($this->model->actual_time) . '<br/> Timer run not allowed on this task';
        }

        $work_time = \Yii::$app->formatter->asHours($this->model->actual_time, '%02d:%02d');
        $class = ($this->model->actual_time > $this->model->estimated_time) ? 'btn btn-danger' : 'btn btn-success';

        return $this->render('_view', [
            'model' => $this->model,
            'work_time' => $work_time,
            'timerClass' => $class
        ]);
    }
}
