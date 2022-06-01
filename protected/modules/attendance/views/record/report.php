<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="wrapper">
	<div class="content-section">
		<div class="row">
			<div class="col-md-12">

				<div class="card">
					<div class="card-body">

					<div class="card-header">Attendance Report: <?php

    echo ($model != null) ? $model->full_name : "";
    ?></div>
					<div id="page">
							<div class="table-responsive">
								<table align="center" width="100%" border="1" cellspacing="0"
									cellpadding="5px" class="table table-bordered">
									<tr bgcolor="#ccc">
										<th class="subheading">S.No.</th>
										<th class="subheading">Date</th>
										<th class="subheading">Actions</th>

									</tr>
<?php

$date = isset($model->profile->joining_date) ? $model->profile->joining_date : date('Y-m-d');
$cur_date = date('Y-m-d');
?>
	<?php
$count = 0;
while (strtotime($date) <= strtotime($cur_date)) {
    ?>
 		<tr>
 			<td><?=++ $count;?></td>
 			<td> <?=date("F Y", strtotime($cur_date));?></td>
 			<?php
    $month = date('m', strtotime($cur_date));
    $year = date('Y', strtotime($cur_date));
    ?>
 			<?php

    $day = strtotime($year . '-' . $month . '-01');
    ?>
 			<td><a class="btn btn-warning" href="<?=Url::toRoute(['monthly-report','date' => $day,'user_id' => $model->id]);?>">View Attendance</a>
 			<a class="btn btn-info" href="<?=Url::toRoute(['export','export' => 1,'company_id' => $model->profile->company_id,'date' => $cur_date,'user_id' => $model->id]);?>">Export </a>
 			</td>
 		</tr>
 		<?php
    $cur_date = date("Y-m-d", strtotime("-1 month", strtotime($cur_date)));
}
?>
		</table>
							</div>
						</div>

			</div>
		</div>
	</div>
</div>
</div>
</div>