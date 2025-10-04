<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $this yii\web\View */
/** @var $date string */
?>

<div class="wrapper">
	<div class="content-section">
		<div class="row">
			<div class="col-md-12">

				<!-- Filter Form -->
				<div class="card">
					<div class="card-body">
						<div class="row">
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
                                <?=$form->field($model, 'date')->widget(yii\jui\DatePicker::class, ['options' => ['class' => 'form-control'],'clientOptions' => ['changeMonth' => true,'changeYear' => true]])->label('Date');?>
                            </div>

							<div class="col-md-2">
                                <?=Html::submitButton('OK', ['class' => 'btn-success btn btn-sm mt-4','id' => 'mark-btn','name' => 'ok','type' => 'submit'])?>
                            </div>

                            <?php TActiveForm::end(); ?>

                            <div class="col-md-4 ps-0">
								<a href="<?= Url::toRoute(['download-pdf', 'date' => $date]) ?>"
									class="btn btn-success vd_btn btn-sm text-success mt-4"> <i
									class="fa fa-download append-icon"></i> PDF
								</a>
							</div>
						</div>
					</div>
				</div>

				<!-- Reading Sheet -->
				<div class="card">
					<div class="card-header">Reading Sheet</div>
					<div class="card-body">
						<div id="page">
							<div class="table-responsive">
								<table align="center" width="100%" border="1" cellspacing="0"
									cellpadding="5px" class="table table-bordered">
									<tr bgcolor="#ccc">
										<td colspan="7" class="text-center"><b>Date : <?= date('d F Y', strtotime($date)) ?>
                                                ( <?= date('l', strtotime($date)) ?> )</b>
										</td>
									</tr>
									<tr>
										<th class="subheading" style="padding: 0.5rem">SR. No.</th>
										<th class="subheading" style="padding: 0.5rem">Date</th>
										<th class="subheading" style="padding: 0.5rem" width="15%">Time</th>
										<th class="subheading" style="padding: 0.5rem">Meter</th>
										<th class="subheading" style="padding: 0.5rem">Reading</th>
										<th class="subheading" style="padding: 0.5rem">Total Charges</th>
										<th class="subheading" style="padding: 0.5rem">Created on</th>
									</tr>

                                    <?php if (!empty($readings)): ?>
                                        <?php foreach ($readings as $reading): ?>
                                            <tr>
										<td style="padding: 0.5rem"><?= $reading->id ?></td>
										<td style="padding: 0.5rem"><?= $reading->date ?></td>
										<td style="padding: 0.5rem"><?= $reading->time ?></td>
										<td style="padding: 0.5rem"><?= $reading->meter->meter_number ?></td>
										<td style="padding: 0.5rem"><?= $reading->value ?></td>
										<td style="padding: 0.5rem"><?= $reading->value * $reading->getUnitRate() ?></td>
										<td style="padding: 0.5rem"><?= $reading->created_on ?></td>
									</tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
										<td colspan="7" class="text-center text-muted">No readings
											found for this date</td>
									</tr>
                                    <?php endif; ?>
                                </table>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>
