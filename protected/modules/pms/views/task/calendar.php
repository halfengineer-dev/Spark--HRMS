<?php
use yii\web\JsExpression;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii2fullcalendar\models\Event;

use app\modules\pms\models\Task;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Calenders'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');



$y = Yii::$app->request->getQueryParam('id');

$models = Task::find()->where([
    'in',
    'state_id',
    [
        Task::STATE_NEW,
        Task::STATE_ASSIGNED,
        Task::STATE_INPROGRESS,
       
    ]
])->andWhere([
    'project_id' => $y
]);
$events = [];
foreach ($models->each() as $model) {
    $event = new Event();
    $event->id = $model->id;
    $event->title = $model->title . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->end_date));
    $event->backgroundColor = "#fa5604";
    $events[] = $event;
}

$query = Invoice::find()->where([
    'in',
    'state_id',
    [
        Invoice::STATE_DRAFT,
        Invoice::STATE_SUBMITTED
    ]
])->andWhere([
    'project_id' => $y
]);
foreach ($query->each() as $model) {
    $event = new Event();
    $event->id = $model->id;
    $event->title = $model->title . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->invoiced_on));
    $event->backgroundColor = "#2874a6";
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
    'project_id' => $y
]);
foreach ($query->each() as $model) {
    $event = new Event();
    $event->id = $model->id;
    $event->title = $model->title . '[' . $model->getState() . ']';
    $event->url = $model->url;
    $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_end_date));
    $event->backgroundColor = "#2874a6";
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

