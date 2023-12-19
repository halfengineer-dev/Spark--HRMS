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
use yii\helpers\Url;

/**
 * This is just an example.
 */
class TopNavbar extends TBaseWidget
{

    public function getCurrentTimer()
    {
        $t = [];
        $timer = PmsTimer::find()->where([
            'created_by_id' => \Yii::$app->user->id,
            'state_id' => PmsTimer::STATE_START
        ])->one();
        if (! empty($timer)) {
            $t['link'] = $timer->task->linkify();
            $t['stop'] = Url::toRoute([
                '/pms/timer/stop',
                'id' => $timer->task_id
            ]);
            $t['id'] = $timer->task_id;
        }
        if (empty($timer)) {
            $qaTimer = QaTimer::find()->where([
                'created_by_id' => \Yii::$app->user->id,
                'state_id' => QaTimer::STATE_START
            ])->one();
            if (! empty($qaTimer)) {
                $t['link'] = $qaTimer->request->linkify();
                $t['stop'] = Url::toRoute([
                    '/pms/timer/stop',
                    'id' => $qaTimer->request_id
                ]);
                $t['id'] = $qaTimer->request_id;
            } else {
                $HelpTimer = HelpdeskTimer::find()->where([
                    'created_by_id' => \Yii::$app->user->id,
                    'state_id' => HelpdeskTimer::STATE_START
                ])->one();
                if (! empty($HelpTimer)) {
                    $t['link'] = $HelpTimer->ticket->linkify();
                    $t['stop'] = Url::toRoute([
                        '/pms/timer/stop',
                        'id' => $HelpTimer->ticket->id
                    ]);
                    $t['id'] = $HelpTimer->helpdesk_id;
                }
            }
        }
        return $t;
    }

    public function renderHtml()
    {
        $timer = $this->getCurrentTimer();
        $view = $this->getView();
        if ($timer) {
            $url = $timer['stop'];
            $view->registerJs("
        var base_url = '$url';
         $(document).ready(function() {
         	function setHeight() {
         		windowHeight = $(window).innerHeight() -40; 
         		$('.main_wrapper').css('min-height', windowHeight); 
         	}
         	setHeight(); 
         	$(window).resize(function() { 
         		setHeight(); 
         	});
          
         	$(document).delegate('#stop-btn','click',function(){
         	
         		 $.ajax({
         	         'url': base_url , 
         	         'success':function(response) { 
         	        	 if ( response.status == 'OK' ) {
             	        	  $('#timer-run').html(response.html); 
             				 location . reload();
                            }
                        },
         	         'error':function(data){ 
         		         console.log('data'+data); 
         	            // alert(data); 
         	         }
         	     });
         	});
         });
");
        }
        echo $this->render('top-navbar', [
            'time' => $timer
        ]);
    }
}
