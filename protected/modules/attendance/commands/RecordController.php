<?php
namespace app\modules\attendance\commands;

use yii\console\Controller;
use app\models\User;
use yii\base\Exception;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Record;

class RecordController extends Controller
{

    public function actionSyncAttendence($date = null)
    {
        //TODO:start here
        $arr = [];
        $presentUser = [];
        $activeUser=[];
        User::log("Updating user Attandance ");
            try {
                if ($date != null) {
                    $date = date('Y-m-d', $date);
                    $attendance_events = Event::find()->where([
                        'date'=>$date
                    ])->all();
                } else {
                    $date = date('Y-m-d');
                    $attendance_events = Event::find()->where([
                        'date'=>$date
                    ])->all();
                    
                }
                foreach ($attendance_events as $attendance_event) {
                    $model = Event::find()->where([
                        'user_id' => $attendance_event->user_id,
                        'date' => $attendance_event->date
                    ])->one();
                   
                    if ($model == null)
                        $model = new Event();
                        $model->user_id =$model['user_id'];
                        $model->event_type_id = $model['event_type_id'];
                        $model->date = $model['date'];
                        $model->time = date('H:i:s', strtotime($model['created_on']));
                       
                        if ($model->save()) {
                            $arr['ids'][] = $model->id;
                            
                     }
                   
                      $attend = Record::find()->where([
                          'user_id' => $model->user_id,
                          'day' => $model->date
                      ])->one();
                    
                      if ($attend == null) {
                          $attendence = new Record();
                          $attendence->user_id = $model->user_id;
                          $attendence->type_id = Record::TYPE_AUTO;
                          $dayname = date('l', strtotime($date));
                          $attendence->state_id = ($dayname != "Saturday") ? Record::STATE_PRESENT : Record::STATE_EXTRA_PAYABLE;
                          
                          $attendence->day = $date;
                          $attendence->in_time=$model->time;
                          $attendence->out_time="0";
                          $attendence->total_working_hours="0";
                          $attendence->created_by_id = $model->user_id;
                          if ($attendence->save()) {
                              $presentUser[] = $attendence;
                          
                          }
                         
                      }
                      $presentUser[] = $attend->user_id;
                }
            
                $users = User::findActive();
                foreach($users->each() as $user){
                    $activeUser[]=$user->id;
                } 
                $absentUser= array_diff($activeUser,$presentUser);
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        
    }
}

