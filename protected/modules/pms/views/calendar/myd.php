<?php
use app\base\TPageHeader;
use app\models\User;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Calendars'),
    'url' => [
        '/calendar/index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>

<div class="wrapper">
	<div class="card">
		<div class="calendar-index">
				<?=  TPageHeader::widget(['title' => 'Release']); ?>
                    				<?php
                        $JSEventClick = <<<EOF
                        function(calEvent, jsEvent, view) {
                         window.location.href = calEvent.url;
                        }
                        EOF;
                        ?>			
			</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="content-section">
						    

								 <?php

        echo yii2fullcalendar::widget([
            'id' => 'calendar-' . Yii::$app->controller->action->id,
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
	</div>

</div>


