<?php
use app\models\Interview;
use app\models\OfferLetter;
use yii\web\JsExpression;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii2fullcalendar\models\Event;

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

$models = Interview::find()->where([
    'in',
    'state_id',
    [
        Interview::STATE_SCHEDULED,
        Interview::STATE_CONFIRMED
    ]
])->all();
$events = [];
if (! empty($models)) {
    foreach ($models as $model) {
        $event = new Event();
        $event->id = $model->id;
        $event->title = $model->title . '[' . $model->getState() . ']';
        $event->url = $model->url;
        $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->when));
        $event->backgroundColor = "#fa5604";
        $events[] = $event;
    }
}

$models = OfferLetter::find()->where([
    'in',
    'state_id',
    [
        OfferLetter::STATE_SENT,
        OfferLetter::STATE_ACCEPTED
    ]
])->all();
if (! empty($models)) {
    foreach ($models as $letter) {
        $event = new Event();
        $event->id = $letter->id;
        $event->title = $letter->getTitle();
        $event->url = $letter->url;
        $event->start = date('Y-m-d\TH:i:s\Z', strtotime($letter->joining_date));
        $event->backgroundColor = "#2874a6";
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
ō
		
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

