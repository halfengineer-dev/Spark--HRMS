<?php
use yii\web\JsExpression;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii2fullcalendar\models\Event;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;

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
$y = Yii::$app->request->getQueryParam('y', date('Y'));

$query = Invoice::find()->where([
    'in',
    'state_id',
    [
        Invoice::STATE_DRAFT,
        Invoice::STATE_SUBMITTED
    ]
])->andWhere([
    'like',
    'invoiced_on',
    $y
]);

$events = [];
foreach ($query->each() as $model) {
    $event = new Event();
    $event->id = $model->id;
    $event->title = ' Invoice: ' . '[' . $model->amount . ']' . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->invoiced_on));
    $event->backgroundColor = "#3498db";
    $events[] = $event;
}

$query = Milestone::find()->where([
    'in',
    'state_id',
    [
        Milestone::STATE_NSY,
        Milestone::STATE_ONGOING
    ]
])->andWhere([
    'like',
    'planned_end_date',
    $y
]);
foreach ($query->each() as $model) {
    $event = new Event();
    $event->id = $model->id;
    $event->title = ' Milestone: ' . '[' . $model->title . ']' . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_end_date));
    $event->backgroundColor = "#7d3c98";
    $events[] = $event;
}

$projects = Project::findActive();

foreach ($projects->each() as $model) {
    
    $event = new Event();
    $event->id = $model->id;
    $event->title = "End: " . $model . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_end_date));
    $event->backgroundColor = "#fa5604";
    $events[] = $event;
}
foreach ($projects->each() as $model) {
    
    $event = new Event();
    $event->id = $model->id;
    $event->title = "Start: " . $model . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_start_date));
    $event->backgroundColor = "#228B22";
    $events[] = $event;
}

?>


<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class=" panel ">
				<div class="calendar-index">

<?=  \app\components\PageHeader::widget(); ?>

    <?php
    // echo $this->render('_search', ['model' => $searchModel]);
    // $url = Url::toRoute(['/interview/view']);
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
            '/timetrack/default/jsoncalendar'
        ]),
        'eventClick' => new JsExpression($JSEventClick)
    ]
]);
?>

		
		
	</div>

	</div>
</div>

