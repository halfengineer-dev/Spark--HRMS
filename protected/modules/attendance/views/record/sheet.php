<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="wrapper">
	<div class="content-section clearfix">
		<div class="row">
			<div class="col-md-12">

				<div class=" panel ">
					<div class=" panel-body ">
<?php

$form = TActiveForm::begin([
    // 'layout' => 'horizontal',
    'id' => 'template-form',
    'method' => 'GET'
]);
?>


<div class="col-sm-6 col-sm-offset-3">
<?php
echo $form->field($model, 'day')
    ->widget(yii\jui\DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'changeMonth' => true,
        'changeYear' => true
    ]
])
    ->label('Date');

echo Html::button('OK', [
    'class' => 'btn-success btn btn-sm pull-right',
    'id' => 'mark-btn',
    'name' => 'ok',
    'type' => 'submit'
]);

?>
</div>
             <?php TActiveForm::end(); ?>
        <a
							href="<?php echo Url::toRoute(['download-pdf','date'=>$date,'id'=> $company->id])?>"
							class="btn btn-success vd_btn btn-xs text-success vd_bg-green pull-right">
							<i class="fa fa-download append-icon text-success"></i> PDF
						</a>
					</div>
				</div>


				<div class=" panel ">
					<div class="panel-heading head-border">Attendance Sheet</div>
					<div class=" panel-body ">

						<div id="page">
							<div class="table-responsive">
								<table align="center" width="100%" border="1" cellspacing="0"
									cellpadding="5px" class="table table-bordered">
									<tr bgcolor="#ccc">
										<td colspan="6" class="text-center"><b> <?php echo $company->legal_name; ?> </b></td>
									</tr>
									<tr bgcolor="#ccc">
										<td colspan="6" class="text-center"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date('l',strtotime($date))." )";?></b></td>
									</tr>
									<tr>
										<th class="subheading">User ID</th>
										<th class="subheading">Name</th>
										<th class="subheading">Time In</th>
										<th class="subheading">Signature</th>
										<th class="subheading">Time Out</th>
										<th class="subheading">Signature</th>
									</tr>
			<?php

foreach ($users->each() as $user) {
    if ($user->role_id != 0) {
        $leave_request = LeaveRequest::isOnLeave($user->id, $date);

        if ($leave_request != null) {
            if ($leave_request->is_halfday == 0 && $leave_request->is_shortleave == 0) {
                $leave = '<small class="lesshour">On Leave</span>';
            } elseif ($leave_request->is_halfday == 1) {
                $leave = '<small class="lesshour">On HalfDay</span>';
            } elseif ($leave_request->is_shortleave == 1) {
                $leave = '<small class="lesshour">On ShortLeave</span>';
            }
        } else {
            $leave = null;
        }
        ?>
			<tr>

										<td><?php echo $user->id; ?></td>
										<td><?php echo $user->full_name; ?></td>
										<td><?php echo $leave; ?></td>
										<td><?php echo $leave; ?></td>
										<td><?php echo $leave; ?></td>
										<td><?php echo $leave; ?></td>
									</tr>
									
			<?php
    }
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