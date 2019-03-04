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
            '/calendar/json'
        ]),
        'eventClick' => new JsExpression("function(calEvent, jsEvent, view) {
 window.location.href = calEvent.url;
}")
    ]
]);
?>

		
		
	</div>

	</div>
</div>

