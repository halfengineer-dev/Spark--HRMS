<?php
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;
use app\models\User;
use app\modules\employee\models\Package;
use app\modules\employee\models\Relieve;
?>
<?php
$events = [];
$now = strtotime(date('Y-m', strtotime('last month')));
$month_end = date('Y-m-t', strtotime('+ 1 month'));
$month_start = date('Y-m-d', $now);

$relieve = new Relieve();
$relieve = Relieve::find();
$relieve->andWhere([
    '!=',
    'state_id',
    Relieve::STATE_DELETED
]);

$relieve->andWhere([
    'between',
    'last_working_date',
    $month_start,
    $month_end
]);

if (! empty($relieve)) {
    foreach ($relieve->each() as $user_exit) {

        $events[] = ([
            'title' => 'Last Working Day : ' . $user_exit->employee->full_name,
            'start' => $user_exit->last_working_date,
            'allDay' => true,
            'url' => $user_exit->getUrl(),
            'backgroundColor' => "#ff4c4c"
        ]);
    }
}

$query2 = new Relieve();
$query2 = Relieve::find();
$query2->andWhere([
    '!=',
    'state_id',
    Relieve::STATE_DELETED
]);

$query2->andWhere([
    'between',
    'settlement_date',
    $month_start,
    $month_end
]);

if (! empty($query2)) {
    foreach ($query2->each() as $exit) {
        $events[] = ([
            'title' => 'Settlement : ' . $exit->employee->full_name,
            'start' => $exit->settlement_date,
            'allDay' => true,
            'url' => $exit->getUrl(),
            'backgroundColor' => "#33a2ff"
        ]);
    }
}

?>
         <?php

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


		
		





		
