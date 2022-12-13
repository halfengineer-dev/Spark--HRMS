<?php
use app\models\User;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Calendars'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');

?>


<div class="wrapper">
	<div class="card">
		<div class="calendar-index">
				

<?=  \app\components\PageHeader::widget(); ?>

</div>
	</div>

	<div class="page-head">
	<?php if (!User::isGuest())  echo \app\components\TToolButtons::widget(); ?>
		<div class="text-right mt-2">
			<ul class="list-inline color_represent">
				<li><span class="green_sq"></span> Start-Project</li>
				<li><span class="blue_sq"></span> Start-Milestone</li>
				<li><span class="Red_sq"></span> End-Project</li>
				<li><span class="DRed_sq"></span> End-Milestone</li>
				<li><span class="pink_sq"></span> Invoice</li>
				<li><span class="Dpink_sq"></span> ReleaseSheet</li>
				<li></li>
			</ul>
			<div></div>
		</div>
		
		 <?php

echo yii2fullcalendar::widget([
    'id' => 'project-' . Yii::$app->controller->action->id,
    'events' => $events,
    'clientOptions' => [
        'defaultDate' => $y
    ],
    'header' => [
        'center' => 'title',
        'left' => null, // 'prev,next today',
        'right' => null // 'month,agendaWeek'
    ],
    'options' => [
        'lang' => 'eng',
        'ajaxEvents' => Url::to([
            '/timetrack/default/jsoncalendar'
        ])
        // 'eventClick' => new JsExpression($JSEventClick)
    ]
]);

?>
		
	</div>

</div>

