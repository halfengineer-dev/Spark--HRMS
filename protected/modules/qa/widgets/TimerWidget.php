<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa\widgets;

use app\components\TBaseWidget;
use Yii;
use app\modules\qa\models\Timer;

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
                'request_id' => $this->model_id
            ]);

            $work_time = 0;
            $time = 0;
            if ($timers) {
                foreach ($timers->each() as $timer) {

                    if ($timer->state_id == Timer::STATE_START) {

                        $start = new \DateTime($timer->created_on);
                        $stop = new \DateTime();
                        $hours = (($start->diff($stop)->h) * 3600);
                        $minutes = (($start->diff($stop)->i) * 60);
                        $seconds = $start->diff($stop)->s;
                        $work_time = $hours + $minutes + $seconds;
                    }

                    $time = $work_time + $timer->work_time;

                    $work_time = $time;
                }
                $work_time =  Yii::$app->formatter->asDuration($work_time);//("H:i:s", $work_time);
            }
            return $this->render('_view', [
                'model' => $this->model,
                'work_time' => $work_time
            ]);
        }
    }
}
?>

