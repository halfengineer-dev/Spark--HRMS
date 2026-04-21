<?php
use app\base\TPageHeader;
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use app\models\User;
use app\modules\attendance\models\Record;
use app\modules\attendance\models\LeaveRequest;
use app\modules\payroll\models\Attendance;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

?>

<div class="wrapper">
	<div class="card">
		<div class=" card-body">
			<div class="calendar-index">

				<?= TPageHeader::widget(['title' => 'Attendance']); ?>
			</div>
		</div>
	</div>
	<?php if (isset($id) && User::hasAccess(1000, 'HR')) { ?>
		<div class="row bg-white mx-auto mb-20 p-2 summary-row">

		<div class="col-12 d-flex flex-wrap align-items-center">
			<h4 class="me-4">Summary :</h4>
				<?php
    $date = (\Yii::$app->request->get('y')) ? \Yii::$app->request->get('y') : date('Y-m');
    $full_present = Record::getTotalPresentMonthDays($id, $date);
    $half_present = Record::getTotalPresentMonthDays($id, $date, true);
    $extraPayable = Record::getMonthSummary($id, Record::STATE_EXTRA_PAYABLE);
    $extraPayableHalfDay = Record::getMonthSummary($id, Record::STATE_EPH);
    $shortLeave = Record::getMonthSummary($id, Record::STATE_SHORTLEAVE);
    $extraShortLeave = Record::getMonthSummary($id, Record::STATE_EPSL);
    $leaveDays = Attendance::getLiveCalculatedBalance($id);
    $paidDays = $full_present + ($half_present * 0.5) + $extraPayable + ($extraPayableHalfDay * 0.5) + ($extraShortLeave * 0.75) - ($shortLeave * 0.25);
    ?>


				<h6 class="mb-0 me-5">
				<span class="text-success "> Total Paid days : </span> <small><?= $paidDays ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-success "> Present days : </span> <small><?= $full_present ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info "> Balance Leaves : </span> <small><?= $leaveDays; ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-success">Extra Payable : </span> <small><?= $extraPayable ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-success ">Extra Payable Half day : </span> <small><?= $extraPayableHalfDay ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-success ">Extra Payable Short Leave : </span> <small><?= $extraShortLeave ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info "> Half day : </span> <small><?= Record::getMonthSummary($id, Record::STATE_HALFDAY) ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info ">UnApproved Half day : </span> <small><?= Record::getMonthSummary($id, Record::STATE_UNAPPROVED_HD) ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info">Leave : </span> <small><?= Record::getMonthSummary($id, Record::STATE_LEAVE) ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info">Short Leave : </span> <small><?= Record::getMonthSummary($id, Record::STATE_SHORTLEAVE) ?></small>
			</h6>

			<h6 class="mb-0 me-5">
				<span class="text-danger">Absent Days :</span> <small><?= Record::getMonthSummary($id, Record::STATE_ABSENT) ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-danger "> Sick days : </span> <small><?= Record::getMonthSickData($id) ?></small>
			</h6>

		</div>
	</div>
	<?php } ?>
	<div class="page-head">
		<?php

if (! User::isGuest())
    echo \app\components\TToolButtons::widget();
?>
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