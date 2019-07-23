<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="wrapper">
	<div class="vd_content-section clearfix">
		<div class="row">
			<div class="col-md-12">

				<div class=" panel ">
					<div class=" panel-body ">
					<div class=" panel ">
					<div class="panel-heading head-border">Attendance Report: <?php echo ($model != null)? $model->full_name:"";?></div>
					<div class=" panel-body ">

						<div id="page">
							<div class="table-responsive">
								<table align="center" width="100%" border="1" cellspacing="0"
									cellpadding="5px" class="table table-bordered">
									<tr bgcolor="#ccc">
										<th class="subheading">User ID</th>
										<th class="subheading">Name</th>
										<th class="subheading">Time In</th>

									</tr>
<?php $date = isset($model->profile->joining_date) ? $model->profile->joining_date : date('Y-m-d'); 
       $cur_date = date('Y-m-d');
 ?>
	<?php 
 			$count = 0;
 			while(strtotime($date) <= strtotime($cur_date)) { ?>
 		<tr>
 			<td><?php echo ++$count; ?></td>
 			<td> <?php echo date("F Y",strtotime($cur_date)); ?></td>
 			<?php $month = date('m',strtotime($cur_date)); $year = date('Y',strtotime($cur_date));?>
 			<?php $day = strtotime($year.'-'.$month.'-01');?>
 			<td><a href="<?php echo Url::toRoute(['monthly-report','date'=>$day,'user_id'=>$model->id]); ?>">View Attendance</a></td>
 		</tr>
 		<?php 
 			$cur_date = date ("Y-m-d", strtotime("-1 month", strtotime($cur_date)));
 		}?>
		</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>