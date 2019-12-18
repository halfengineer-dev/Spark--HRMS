<?php
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;
use app\modules\attendance\models\LeaveRequest;
use app\models\User;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\Record;
?>
<?php
$events = [];
$now = strtotime(date('Y-m', strtotime('last month')));
$month_end = date('Y-m-t', strtotime('+ 1 month'));
$month_start = date('Y-m-d', $now);
$query = LeaveRequest::find();
$query->andWhere([
    'not in',
    'state_id',
    LeaveRequest::STATE_CANCELLED
]);
$query->andWhere([
    'between',
    'start_date',
    $month_start,
    $month_end
]); 
$query->andWhere([
    'created_by_id'=>\Yii::$app->user->id,
]);

$users = $query;
foreach ($users->each() as $user) {
    $dates = explode(',', $user->start_date);
    foreach ($dates as $date) {
        $date = trim($date);
        
        if ($user->state_id == User::STATE_ACTIVE && strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {

            if ($user->createdBy != null && $user->createdBy->department != null) {
                $name = $user->createdBy->full_name . ' [' . $user->createdBy->department . ']';
            } else {
                $name = $user->createdBy->full_name;
            }

            if ($user->is_halfday == 1) {
                $title = $name . ' (H)';
            } elseif ($user->is_shortleave == 1) {
                $title = $name . ' (S)';
            } else {
                $title = $name;
            }

            $events[] = ([
                'title' => $title,
                'start' => $date,
                'url' => $user->getUrl(),
                'backgroundColor' => "#228B22"
            ]);
        }
    }
}

$holiday = Holiday::find();
$holiday->andWhere([
    'between',
    'day',
    $month_start,
    $month_end
]);
$holiday->andWhere([
    'created_by_id'=>\Yii::$app->user->id,
]);
$users = $holiday;
foreach ($users->each() as $user) {
    $dates = explode(',', $user->day);
    foreach ($dates as $date){
            if (strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {
                $events[] = ([
                    'title' => 'Holiday : ' . $user->title,
                    'start' => $date,
                    'url' => $user->getUrl()
                ]);
            }
        }
    }
    
    $attendence = Record::find();
    $attendence->andWhere([
        'not in',
        'state_id',
        Record::STATE_ABSENT,
        Record::STATE_UNAPPROVED_HD
    ]);
    $attendence->andWhere([
        'between',
        'day',
        $month_start,
        $month_end
    ]);
    $attendence->andWhere([
        'created_by_id'=>\Yii::$app->user->id,
    ]);
    $users = $attendence;
    foreach ($users->each() as $day) {
        $user = $day;
        if ($user != null && $user->state_id == User::STATE_ACTIVE) {
     
            $u_dept = $day->user->department != null ? ' [ ' . $day->user->department . ' ]' : null;

            if (strtotime($day) >= strtotime($month_start) && strtotime($day) <= strtotime($month_end)) {

                if ($day->state_id == Record::STATE_UNAPPROVED_HD) {
                    $atitle = $day->user->full_name . ' (H)' . $u_dept;
                } else {
                    $atitle = $day->user->full_name . $u_dept;
                }

                $events[] = array(
                    'title' => $atitle,
                    'start' => $day->day,
                    'url' => $day->getUrl(),
                    'backgroundColor' => "#FF0000"
                );
            }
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



<div class="page-head">
	<div class="text-right">
		<ul class="list-inline color_represent">
			<li><span class="green_sq"></span> Approved</li>
			<li><span class="blue_sq"></span> Pending</li>
			<li><span class="Red_sq"></span> Rejected</li>
			<li><span class="DRed_sq"></span> Absent</li>
			<li></li>
		</ul>
		<div></div>
	</div>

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







