<?php
use app\base\TPageHeader;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;
use function GuzzleHttp\default_user_agent;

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
				<?=  TPageHeader::widget(); ?>
			</div>
		</div>
		<div class="card">
			<div class="card-body">
				<div class="content-section clearfix">
						
						 <?php
						    $JSEventClick = <<<EOF
						function(calEvent, jsEvent, view) {
						 window.location.href = calEvent.url;
						}
						EOF;
						    ?>
						    
						    
							<?php
							
							echo yii2fullcalendar::widget([
							    'id' => 'calendar-' . Yii::$app->controller->action->id,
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
			
		</div>


