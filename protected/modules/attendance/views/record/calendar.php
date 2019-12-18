<?php
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class=" panel ">
				<div class="calendar-index">
				

<?=  \app\components\PageHeader::widget(); ?>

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
			<div class="text-right">
				<ul class="list-inline color_represent">
					<li><span class="green_sq"></span> Approved</li>
					<li><span class="blue_sq"></span> Pending</li>
					<li><span class="Red_sq"></span> Rejected</li>
					<li><span class="DRed_sq"></span> Absent</li>
					<li></li>
				</ul>
				<div></div>
			</div>

			 <?php

    echo yii2fullcalendar::widget([
        'id' => 'record-' . Yii::$app->controller->action->id,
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
</div>

	</div>
</div>

