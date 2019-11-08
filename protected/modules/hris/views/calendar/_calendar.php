<?php
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

?>

<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class=" panel-body">
				<div class="calendar-index">

					<h2><?= ucwords( Yii::$app->controller->action->id)?> Calendar</h2>



				</div>
			</div>
		</div>
		<div class="page-head">
		 <?php
echo yii2fullcalendar::widget([
    'id' => 'calendar-' . Yii::$app->controller->action->id,
    'events' => $events,
    'options' => [
        'lang' => 'eng',
        // 'eventClick' => new JsExpression($JSEventClick)
    ]
]);
?>
		
	</div>

	</div>
</div>

