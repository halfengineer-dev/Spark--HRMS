<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;
use yii2fullcalendar\yii2fullcalendar;
use yii\web\JsExpression;
?>

<div class="wrapper">
	<div class="content-section clearfix">
		<div class="row">
			<div class="col-md-12">

				<div class=" panel ">
					<div class=" panel-body ">
					<div class=" panel ">
					<div class="panel-heading head-border">Attendance</div>
						<div class=" panel ">
			<div class=" panel ">
				<div class="calendar-index">		

    <?php
    $JSEventClick = <<<EOF
function(calEvent, jsEvent, view) {
 window.location.href = calEvent.url;
}
EOF;
    ?>

  </div>
			</div>
		</div>
		
				<div class="page-head">
			 <?php

    echo yii2fullcalendar::widget([
        'id' => 'record-' . Yii::$app->controller->action->id,
        'events' => Url::toRoute(['calendar-events','date'=> strtotime($date), 'user_id' => $user_id]),
        'options' => [
            'lang' => 'eng',
            'ajaxEvents' => Url::to([
                '/timetrack/default/jsoncalendar'
            ]),
            'eventClick' => new JsExpression($JSEventClick)
        ]
    ]);
    ?>
</div>
		
		
				</div>
			</div>
		</div>
	</div>
</div>