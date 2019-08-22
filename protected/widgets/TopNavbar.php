<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\widgets;

use app\components\TBaseWidget;
use app\modules\pms\models\Timer as PmsTimer;
use app\modules\qa\models\Timer as QaTimer;
use app\modules\helpdesk\models\Timer as HelpdeskTimer;
/**
 * This is just an example.
 */
class TopNavbar extends TBaseWidget
{
    
    
    public  function getCurrentTimer()
    {  
        
        $t = [];
        $time=[];
        $timer = PmsTimer::find()->where([
            'created_by_id' => \Yii::$app->user->id,
            'state_id' => PmsTimer::STATE_START
        ])->one();
        if(!empty ($timer)){
            $t['link'] = $timer->task->linkify();
            $t['id'] = $timer->task_id;
            $time[] = $t;
        }   
        if(empty($timer)){
            $qaTimer = QaTimer::find()->where([
                'created_by_id' => \Yii::$app->user->id,
                'state_id' => QaTimer::STATE_START
            ])->one();
            if(!empty($qaTimer)){
                $t['link'] = $qaTimer->request->linkify();
                $t['id'] = $qaTimer->request_id;
                $time[] = $t;
            }else{
                $HelpTimer = HelpdeskTimer::find()->where([
                    'created_by_id' => \Yii::$app->user->id,
                    'state_id' => HelpdeskTimer::STATE_START
                ])->one();
                if(!empty($HelpTimer)){
                    $t['link'] = $HelpTimer->ticket->linkify();
                    $t['id'] = $HelpTimer->helpdesk_id;
                    $time[] = $t;
                }
            }
        }
        return $t;
    }
    
    
    public function renderHtml()
    {
        $posts = $this->getCurrentTimer(); 
        echo $this->render('top-navbar', [
            'time' => $posts
          
        ]);
    }
}
