<?php
use app\components\TActiveForm;
use app\models\User;
use app\modules\company\models\Company;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="wrapper">
	<div class="content-section">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
                    <?php
                    $form = TActiveForm::begin([
                        'options' => [
                            'class' => 'row'
                        ],
                        'action' => Url::current(),
                        'method' => 'GET',
                        'enableAjaxValidation' => false
                    ]);
                    ?>
                    <div class="col-md-3">
                    <?php
                    echo $form->field($model, 'company_id')
                        ->dropDownList($model->getCompanyDropdown(), [
                        'prompt' => 'Select Company'
                    ])
                        ->label("Company")?>
                    </div>
                    <div class="col-md-3">
                    <?php
                    $data = User::listData(User::findActive()->orderBy('full_name ASC')->all());
                    echo $form->field($model, 'user_id')->widget(Select2::classname(), [
                        'data' => $data,
                        'options' => [
                            'placeholder' => 'Select User ...'
                        ],
                        'pluginOptions' => [
                            'allowClear' => true
                        ]
                    ]);
                    ?>
                    </div>
                    <div class="col-md-2">
                      <?php
                    echo Html::button('OK', [
                        'class' => 'btn-success btn btn-sm mt-4',
                        'name' => 'ok',
                        'type' => 'submit'
                    ]);
                    ?>
                    </div>
                      <?php
                    TActiveForm::end();
                    ?>
           			 </div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
					<div class="card-header">Monthly Attendance Report</div>
						<div id="page">
							<div class="table-responsive">
								<table align="center" width="100%" border="1" cellspacing="0"
									cellpadding="5px" class="table table-bordered">
									<tr bgcolor="#ccc">
										<th class="subheading">S.NO.</th>
										<th class="subheading">Date</th>
										<th class="subheading">Export</th>
									</tr>
                                            <?php
                                            $lastYear = date("Y", strtotime("-1 years"));
                                            $cur_date = date('Y-m');
                                            $date = strtotime(date('Y-m-d'));
                                            ?>
                                            	<?php
                                            $count = 0;
                                            while ($lastYear < date("Y", $date)) {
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
                                            		<td>
                                            		 <a class="btn btn-info" href="<?=Url::toRoute(['export','export' => 1,'company_id' => $model->company_id,'date' => $cur_date,'user_id' => $model->user_id]);?>">Export </a>
                                            		</td>
                                            	</tr>
                                             		<?php
                                                $cur_date = date("Y-m-d", strtotime("-1 month", strtotime($cur_date)));
                                                $date = strtotime($cur_date);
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