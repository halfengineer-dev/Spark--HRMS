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

$query = new LeaveRequest();
$query = LeaveRequest::find();
$query->andWhere([
    '!=',
    'state_id',
    LeaveRequest::STATE_CANCELLED
]);
$query->andWhere([
    'between',
    'start_date',
    $month_start,
    $month_end
]);

foreach ($query->each() as $day) {
    $dates = explode(',', $day->start_date);
    foreach ($dates as $date) {
        $date = trim($date);
        if ($day->state_id == User::STATE_ACTIVE && strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {

            if ($day->createdBy != null && $day->createdBy->department != null) {
                $name = $day->createdBy->full_name . ' [' . $day->createdBy->department . ']';
            } else {
                $name = $day->createdBy->full_name;
            }

            if ($day->is_halfday == 1) {
                $title = $name . ' (H)';
            } elseif ($day->is_shortleave == 1) {
                $title = $name . ' (S)';
            } else {
                $title = $name;
            }

            $events[] = ([
                'title' => $title,
                'start' => $date,
                'url' => $day->getUrl(),
                'backgroundColor' => "#228B22"
            ]);
        }
    }
    $holiday = new Holiday();
    $holiday = Holiday::find();
    $holiday->andWhere([
        'between',
        'day',
        $month_start,
        $month_end
    ]);

    foreach ($holiday->each() as $day) {
        $dates = explode(',', $day->day);
        foreach ($dates as $date) {
            if (strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {
                $events[] = ([
                    'title' => 'Holiday : ' . $day->title,
                    'start' => $date,
                    'url' => $day->getUrl()
                ]);
            }
        }
    }
    $attendence = new Record();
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

    foreach ($attendence->each() as $day) {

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
                    'backgroundColor' => "#ff4c4c"
                );
            }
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







