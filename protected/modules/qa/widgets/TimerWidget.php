<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa\widgets;

use app\components\TBaseWidget;
use Yii;
use app\modules\qa\models\Timer;
use app\modules\qa\models\Request;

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

        if ($this->model == null || ! ($this->model instanceof Request)) {
            // Throw Exception
        }

        if (in_array($this->model->state_id, [
            Request::STATE_ASSIGNED,
            Request::STATE_INPROGRESS
        ]) && ($this->model->assign_to_id == \Yii::$app->user->id)) {
            $this->readOnly = false;
        }
    }

    public function renderHtml()
    {
        $work_time = $this->model->getActualTime();

        if ($this->readOnly) {
            return $work_time;
        }

        return $this->render('_view', [
            'model' => $this->model,
            'work_time' => $work_time
        ]);
    }
}
?>

