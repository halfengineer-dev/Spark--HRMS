<?php
use app\base\TPageHeader;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use app\models\User;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

?>

<div class="wrapper">
	<div class="card">
		<div class=" card-body">
			<div class="calendar-index">
				
				<?=  TPageHeader::widget(['title' => 'Attendance']); ?>
			</div>
		</div>
	</div>
	<div class="page-head">
     <?php if (!User::isGuest())  echo \app\components\TToolButtons::widget(); ?>
								 <?php

        echo yii2fullcalendar::widget([
            'id' => Yii::$app->controller->module->id . Yii::$app->controller->action->id,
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
                'lang' => 'eng'
            ]
        ]);
        ?>
	
	</div>

</div>


