<?php
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheetItem;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii2fullcalendar\models\Event;
use yii\web\JsExpression;
?>

    <?php
    $y = Yii::$app->request->getQueryParam('y', date('Y'));
    $events = [];
    $projects = Project::findActive();

    foreach ($projects->each() as $model) {

        $event = new Event();
        $event->id = $model->id;
        $event->title = "End: " . $model;
        $event->url = $model->url;
        $event->start = date('Y-m-d', strtotime($model->planned_end_date));
        $event->backgroundColor = "#fa5604";
        $event->borderColor = "#fa5604";
        $events[] = $event;
    }
    foreach ($projects->each() as $model) {

        $event = new Event();
        $event->id = $model->id;
        $event->title = "Start: " . $model;
        $event->url = $model->url;
        $event->start = date('Y-m-d', strtotime($model->planned_start_date));
        $event->backgroundColor = "#228B22";
        $event->borderColor = "#228B22";
        $events[] = $event;
    }

    $query = ReleaseSheetItem::find()->where([
        'in',
        'state_id',
        [
            ReleaseSheetItem::STATE_RELEASED
        ]
    ]);
    foreach ($query->each() as $model) {

        $event = new Event();
        $event->id = $model->id;
        $event->title = ' Release: ' . $model->project->title;
        $event->url = $model->url;
        $event->start = date('Y-m-d', strtotime($model->releaseSheet->date));
        $event->backgroundColor = "#FF9966";
        $event->borderColor = "#FF9966";
        $events[] = $event;
    }

    $JSEventClick = <<<EOF
    function(calEvent, jsEvent, view) {
     window.location.href = calEvent.url;
    }
    EOF;
    ?>

<div class="page-head"></div>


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



		
		





		
