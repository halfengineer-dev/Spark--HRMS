<?php

use yii\web\JsExpression;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii2fullcalendar\models\Event;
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

$models = Project::find()->where([
    'in',
    'state_id',
    [
        Project::STATE_NSY,
        Project::STATE_PLAN,
        Project::STATE_DEV,
        Project::STATE_MAINTANCE
    ]
])->andWhere([
    'like',
    'planned_end_date',
    $y
]);
$events = [];
    foreach ($models->each() as $model) {
        $event = new Event();
        $event->id = $model->id;
        $event->title = $model->title . '[' . $model->getState() . ']';
        $event->url = $model->url; 
        $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_end_date));
        $event->backgroundColor = "#fa5604";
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

