<?php
use app\modules\pms\models\Project;
use yii2fullcalendar\yii2fullcalendar;
use yii2fullcalendar\models\Event;
use yii\helpers\Url;
use yii\web\JsExpression;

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

$models = Project::find()->where([
    'in',
    'state_id',
    [
        Project::STATE_ACTIVE,
    ]
])->all();
$events = [];
if (! empty($models)) {
    foreach ($models as $model) {
        $event = new Event();
        $event->id = $model->id;
        $event->title = $model->title . '[' . $model->getState() . ']';
        $event->url = $model->url;
        $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_start_date));
        $event->backgroundColor = "#fa5604";
        $events[] = $event;
    }
}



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

		
		 <?php

echo yii2fullcalendar::widget([
    'events' => $events,
    'options' => [
        'lang' => 'eng',
        'ajaxEvents' => Url::to([
            '/pms/default/jsoncalendar'
        ]),
        'eventClick' => new JsExpression($JSEventClick)
    ]
]);
?>

		
		
	</div>

	</div>
</div>

