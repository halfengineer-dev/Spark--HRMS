<?php
use app\components\PageHeader;
use app\models\User;
use yii2fullcalendar\yii2fullcalendar;
use yii\web\JsExpression;
/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

?>

<div class="wrapper">
	<div class="card">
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
	<div class="page-head">
		 <?php
echo yii2fullcalendar::widget([
    'id' => 'calendar-' . Yii::$app->controller->action->id,
    // 'themeSystem' => 'bootstrap5',
    'events' => $events,
    'clientOptions' => [
        'defaultDate' => $y
    ],
    'header' => [
        'center' => 'title',
        'left' => null, // 'prev,next today',
        'right' => 'prev,next' // 'month,agendaWeek'
    ],
    'options' => [
        'lang' => 'eng',
        'eventClick' => new JsExpression($JSEventClick)
    ]
]);
?>
		
	</div>

</div>
