<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\company\models\Company;
use app\modules\employee\models\Profile;
?>

<div class="wrapper">
	<div class="content-section">
		<div class="row">
			<div class="col-md-12">

				<div class="card">
					<div class="card-body">
						<div class="row">
							<div class="col-md-4">
                                <?php
                                $form = TActiveForm::begin([
                                    'options' => [
                                        'class' => 'row'
                                    ],
                                    'action' => Url::current(),
                                    'id' => 'template-form',
                                    'method' => 'GET'
                                ]);
                                ?>
                                <div class="col-md-5">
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
                                ?>
                                </div>
								<div class="col-md-5">
                                <?php
                                echo $form->field($model, 'company_id')
                                    ->dropDownList($model->getCompanyDropdown())
                                    ->label("Company")?>

								</div>
								<div class="col-md-2">
                                    <?php
                                    echo Html::button('OK', [
                                        'class' => 'btn-success btn btn-sm mt-4',
                                        'id' => 'mark-btn',
                                        'name' => 'ok',
                                        'type' => 'submit'
                                    ]);
                                    ?>
								</div>
  <?php

TActiveForm::end();
?>
					</div>
							<div class="col-md-4 ps-0">
								<a
									href="<?php

        echo Url::toRoute([
            'download-pdf',
            'date' => $date,
            'id' => $company->id
        ])?>"
									class="btn btn-success vd_btn btn-sm text-success mt-4"> <i
									class="fa fa-download append-icon"></i> PDF
								</a>
							</div>
						</div>


					</div>
				</div>


				<div class="card">
					<div class="card-header">Attendance Sheet</div>
					<div class="card-body">
						<div>
							<b>Total Employee : <?php echo $totalEmployee?></b>
						</div>
						<div>
							<b>Present employee : <?php echo $presentEmployee?></b>
						</div>
						<div>
							<b>Today Leave employee : <?php echo $onLeave?></b>
						</div>

						<div id="page">
							<div class="table-responsive">
								<table align="center" width="100%" border="1" cellspacing="0"
									cellpadding="5px" class="table table-bordered">
									<tr bgcolor="#ccc">
										<td colspan="7" class="text-center"><b> <?php

        echo $company->legal_name;
        ?> </b></td>
									</tr>
									<tr bgcolor="#ccc">
										<td colspan="7" class="text-center"><b>Date : <?php

        echo date('d F Y', strtotime($date)) . " ( " . date('l', strtotime($date)) . " )";
        ?></b></td>
									</tr>

									<tr>
										<th class="subheading" style="padding: 0.5rem">User ID</th>
										<th class="subheading" style="padding: 0.5rem">Name</th>
										<th class="subheading" style="padding: 0.5rem" width="15%">Shift</th>
										<th class="subheading" style="padding: 0.5rem">Time In</th>
										<th class="subheading" style="padding: 0.5rem">Signature</th>
										<th class="subheading" style="padding: 0.5rem">Time Out</th>
										<th class="subheading" style="padding: 0.5rem">Signature</th>

									</tr>
			<?php

foreach ($users->each() as $user) {
    if ($user->role_id != 0) {
        $leave_request = LeaveRequest::isOnLeave($user->id, $date);

        if ($leave_request != null) {
            if ($leave_request->is_halfday == 0 && $leave_request->is_shortleave == 0) {
                $leave = '<small class="table-danger">On Leave</span>';
            } elseif ($leave_request->is_halfday == 1) {
                $leave = '<small class="table-danger">On HalfDay</span>';
            } elseif ($leave_request->is_shortleave == 1) {
                $leave = '<small class="table-danger">On ShortLeave</span>';
            }
        } else {
            $leave = null;
        }
        ?>
			<tr>
										<td style="padding: 0.5rem"><?php

        echo $user->id;
        ?></td>
										<td style="padding: 0.5rem"><?php

        echo $user->full_name;
        ?></td>
										<td style="padding: 0.5rem"><?php

        echo $user->profile->getWorkingHours();
        ?></td>
										<td style="padding: 0.5rem"><?php

        echo $leave;
        ?></td>
										<td style="padding: 0.5rem"><?php

        echo $leave;
        ?></td>
										<td style="padding: 0.5rem"><?php

        echo $leave;
        ?></td>
										<td style="padding: 0.5rem"><?php

        echo $leave;
        ?></td>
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