<?php
use app\base\TPageHeader;
use app\models\User;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;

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
				<?php //  TPageHeader::widget(['title' => 'Release']); ?>
			</div>
	</div>
	<div class="card">
		<div class="card-body">
		  <?php if (!User::isGuest())  echo \app\components\TToolButtons::widget(); ?>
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
                'right' => null // 'month,agendaWeek'
            ],
            'options' => [
                'lang' => 'eng',
                'ajaxEvents' => Url::to([
                    '/timetrack/default/jsoncalendar'
                ])
            ]
        ]);
        ?>
					</div>
		</div>
	</div>

</div>


