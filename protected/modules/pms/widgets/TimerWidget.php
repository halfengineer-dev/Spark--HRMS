<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\pms\models\Timer;

/**
 * This is just an example.
 */
class TimerWidget extends TBaseWidget
{

    public $model;

    public $model_id;

    // TODO:create widget according to workflow widget
    public function run()
    {
        if (! \Yii::$app->user->isGuest) {
            $timers = Timer::find()->where([
                'task_id' => $this->model_id
            ]);

            $work_time = "00:00:00";
            $time = "00:00:00";

            if ($timers) {
                foreach ($timers->each() as $timer) {

                    if ($timer->stopped_on == null && $timer->state_id == Timer::STATE_START) {
                        $start = new \DateTime($timer->created_on);
                        $stop = new \DateTime();
                        $work_time = ($start->diff($stop)->h . ':' . $start->diff($stop)->i . ':' . $start->diff($stop)->s);
                    }
                    $time = strtotime($work_time) + strtotime($timer->work_time) - strtotime('00:00:00');
                    $work_time = date('H:i:s', $time);
                }
            }
            return $this->render('_view', [
                'model' => $this->model,
                'work_time' => $work_time
            ]);
        }
    }
}
?>

