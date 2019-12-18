<?php
use app\modules\employee\models\Profile;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;
use app\models\User;
?>

    <?php
    $cur_year = date('Y');
    $events = [];
    $query = Profile::find();
    $query->andWhere([
        '>=',
        'MONTH(`date_of_birth`)',
        'date("m")',
        ]); 
    $query->andWhere([
        'created_by_id'=>\Yii::$app->user->id,
    ]);
    $user = $query->one();
      if($user != null){
      
          if ($user->state_id == User::STATE_ACTIVE) {
            $events[] = [
                'title' => 'Birthday : ' . $user->createdBy->full_name,
                'start' => date($cur_year . '-m-d', strtotime($user->date_of_birth)),
                'allDay' => true,
                'url' => $user->getUrl()
            ];
        }
    }
    
    ?>
        
    <?php
    $JSEventClick = <<<EOF
function(calEvent, jsEvent, view) {
 window.location.href = calEvent.url;
}
EOF;
    ?>


<div class="page-head"></div>


	 <?php

echo yii2fullcalendar::widget([
    'id' => 'calendar-' . Yii::$app->controller->action->id,
    'events' => $events,
    'options' => [
        'lang' => 'eng',
        'ajaxEvents' => Url::to([
            '/timetrack/default/jsoncalendar'
        ]),
        'eventClick' => new JsExpression($JSEventClick)
    ]
]);
?>


		
		





		
