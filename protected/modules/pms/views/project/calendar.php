<?php
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheetItem;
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


$y = Yii::$app->request->getQueryParam('y', date('Y-m'));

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
    $event->title = ' Invoice: ' . $model->project->title;
    $event->url = $model->url;
    $event->start = $model->invoiced_on;
    $event->backgroundColor = "#DC8C8C";
    $event->borderColor = "#DC8C8C";
    $events[] = $event;
}

$query = ReleaseSheetItem::find()->where([
    'in',
    'state_id',
    [
        ReleaseSheetItem::STATE_RELEASED,
        ReleaseSheetItem::STATE_PENDING
    ]
])
->andWhere([
    'like',
    'release_date',
    $y
]);
foreach ($query->each() as $model) {

    $event = new Event();
    $event->id = $model->id;
    $event->title = ' Release: ' . $model->project->title;
    $event->url = $model->url;
    $event->start = $model->release_date;
    $event->backgroundColor = "#FF9966";
    $event->borderColor = "#FF9966";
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
    $event->title = 'End: ' . 'Milestone- ' . $model;
    $event->url = $model->url;
    $event->start = $model->planned_end_date;
    $event->backgroundColor = "#FF952B";
    $event->borderColor = "#FF952B";
    $events[] = $event;
}

foreach ($query->each() as $model) {
    $event = new Event();
    $event->id = $model->id;
    $event->title = 'Start: ' . 'Milestone- ' . $model;
    $event->url = $model->url;
    $event->start = $model->planned_start_date;
    $event->backgroundColor = "#6B8E23";
    $event->borderColor = "#6B8E23";
    $events[] = $event;
}

$projects = Project::findActive();

foreach ($projects->each() as $model) {

    $event = new Event();
    $event->id = $model->id;
    $event->title = "End: " . $model;
    $event->url = $model->url;
    $event->start = $model->planned_end_date;
    $event->backgroundColor = "#fa5604";
    $event->borderColor = "#fa5604";
    $events[] = $event;
}
foreach ($projects->each() as $model) {

    $event = new Event();
    $event->id = $model->id;
    $event->title = "Start: " . $model;
    $event->url = $model->url;
    $event->start = $model->planned_start_date;
    $event->backgroundColor = "#228B22";
    $event->borderColor = "#228B22";
    $events[] = $event;
}

?>


<div class="wrapper">
		<div class="card">
        <div class="calendar-index">
				

<?=  \app\components\PageHeader::widget(); ?>

    <?php
    // echo $this->render('_search', ['model' => $searchModel]);
    // $url = Url::toRoute(['/interview/view']);
   // $JSEventClick = <<<EOF
   // function(calEvent, jsEvent, view) {
   //  window.location.href = calEvent.url;
   // }
   // EOF;
    ?>
</div>
		</div>
		<div class="page-head">
			<div class="text-right">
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
        ]),
        //'eventClick' => new JsExpression($JSEventClick)
    ]
]);

?>
		
	</div>

</div>

