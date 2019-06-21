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

$query = LeaveRequest::getMy();

if($query != null){
    $dates = explode(',', $query->start_date);
    if($query != null){
        $date = trim($query);
        if ($query->state_id == User::STATE_ACTIVE && strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {

            if ($query->createdBy != null && $query->createdBy->department != null) {
                $name = $query->createdBy->full_name . ' [' . $query->createdBy->department . ']';
            } else {
                $name = $query->createdBy->full_name;
            }

            if ($query->is_halfday == 1) {
                $title = $name . ' (H)';
            } elseif ($query->is_shortleave == 1) {
                $title = $name . ' (S)';
            } else {
                $title = $name;
            }

            $events[] = ([
                'title' => $title,
                'start' => $date,
                'url' => $query->getUrl(),
                'backgroundColor' => "#228B22"
            ]);
        }
    }
}
    $holiday = Holiday::getMy();
    if($holiday != null){
        $dates = explode(',', $holiday->day);
        if($query != null){
            if (strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {
                $events[] = ([
                    'title' => 'Holiday : ' . $holiday->title,
                    'start' => $date,
                    'url' => $holiday->getUrl()
                ]);
            }
        }
    }
    
    $attendence = Record::getMy();
    if($attendence != null){

        $user = $attendence->createdBy;
     
        if ($user != null && $user->state_id == User::STATE_ACTIVE) {
         
            $u_dept = $attendence->user->department != null ? ' [ ' . $attendence->user->department . ' ]' : null;

            if (strtotime($attendence) >= strtotime($month_start) && strtotime($attendence) <= strtotime($month_end)) {

                if ($attendence->state_id == Record::STATE_UNAPPROVED_HD) {
                    $atitle = $attendence->user->full_name . ' (H)' . $u_dept;
                } else {
                    $atitle = $attendence->user->full_name . $u_dept;
                }

                $events[] = array(
                    'title' => $atitle,
                    'start' => $attendence->day,
                    'url' => $attendence->getUrl(),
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







