<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\My */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'my-form'
    ]);
    ?>
<div class="row">
		<div class="col-md-12">
<?php
echo $form->errorSummary($model);
?></div>
	</div>
	<div class="row">
		<div class="col-md-5">

			<h4 class="text-center" align="center" style="margin: 5px">
				<strong><u>Feedback Details</u></strong>
			</h4>
			<table width="100%" border="1" cellspacing="0" cellpadding="10"
				class="table-bordered" style="border-collapse: collapse;"
				bordercolor="#999">
				<tr>
					<th><b> Month </b></th>
					<th><b> Skill </b></th>
					<th><b> Performance </b></th>
					<th><b> HardWork </b></th>
					<th><b> Communication </b></th>
					<th><b> Punctuality </b></th>
					<th><b> Attitude </b></th>
					<th><b> Rating</b></th>
				</tr>
               <?php foreach ($feedbacks->each() as $feedback){?>
               <tr>
					<td><?php echo $feedback->month_year ?></td>
					<td><?php echo $feedback->skill ?></td>
					<td><?php echo $feedback->performance?></td>
					<td><?php echo $feedback->hardwork ?></td>
					<td><?php echo $feedback->communication ?></td>
					<td><?php echo $feedback->punctuality ?></td>
					<td><?php echo $feedback->attitude ?></td>
					<td><b><?php echo $feedback->getOverAllRate() ?></b></td>
				</tr>
               <?php }?>
               <tr>
					<th>Total</th>
					<th><?php echo $feedbacks->sum('skill') ?></th>
					<th><?php echo $feedbacks->sum('performance')?></th>
					<th><?php echo $feedbacks->sum('hardwork') ?></th>
					<th><?php echo $feedbacks->sum('communication') ?></th>
					<th><?php echo $feedbacks->sum('punctuality') ?></th>
					<th><?php echo $feedbacks->sum('attitude') ?></th>
					<th><h4><?php echo $feedback->goal->final_rating ?>/10</h4></th>
				</tr>
			</table>

		</div>
		<div class="col-md-7 mt-2">
			<div class="row">
				<div class="col-lg-6">
                    	<?php
                     echo $form->field($model, 'performance')->widget(RangeInput::classname(), [
                            'options' => [
                                'placeholder' => '(0 - 10)'
                            ],
                            'html5Container' => [
                                'style' => '90%'
                            ],
                            'html5Options' => [
                                'min' => 0,
                                'max' => 10
                            ]
                        ]);
                        ?>
                    	 <?php
                    echo $form->field($model, 'workload')->widget(RangeInput::classname(), [
                        'options' => [
                            'placeholder' => '(0 - 10)'
                        ],
                        'html5Container' => [
                            'style' => '90%'
                        ],
                        'html5Options' => [
                            'min' => 0,
                            'max' => 10
                        ]
                    ]);
                    ?>
			 </div>
			 <div class="col-lg-6">
				<?php echo  $form->field($model, 'others')->textarea(['rows' => 6])->label('Acheivements');  ?>
			</div>
			<div class="col-lg-6">
				<?php
                    echo $form->field($model, 'training_ability')->widget(RangeInput::classname(), [
                        'options' => [
                            'placeholder' => '(0 - 10)'
                        ],
                        'html5Container' => [
                            'style' => '90%'
                        ],
                        'html5Options' => [
                            'min' => 0,
                            'max' => 10
                        ]
                     ]);
                   ?>
                    <?php
                    echo $form->field($model, 'attitude')->widget(RangeInput::classname(), [
                        'options' => [
                            'placeholder' => '(0 - 10)'
                        ],
                        'html5Container' => [
                            'style' => '90%'
                        ],
                        'html5Options' => [
                            'min' => 0,
                            'max' => 10
                        ]
                    ]);
                    ?>
				
			</div>

			<div class="col-lg-6">
				 <?php echo   $form->field($model, 'new_skill')->textarea(['rows' => 6]); ?>
			</div>

				<div class="col-lg-6">
				<?php
                            echo $form->field($model, 'communication')->widget(RangeInput::classname(), [
                                'options' => [
                                    'placeholder' => '(0 - 10)'
                                ],
                                'html5Container' => [
                                    'style' => '90%'
                                ],
                                'html5Options' => [
                                    'min' => 0,
                                    'max' => 10
                                ]
                            ]);
                            ?>
                        	 <?php
                        echo $form->field($model, 'punctuality')->widget(RangeInput::classname(), [
                            'options' => [
                                'placeholder' => '(0 - 10)'
                            ],
                            'html5Container' => [
                                'style' => '90%'
                            ],
                            'html5Options' => [
                                'min' => 0,
                                'max' => 10
                            ]
                        ]);
                        ?>
			</div>

			<div class="col-lg-6">
				 <?php echo  $form->field($model, 'proactive_action')->textarea(['rows' => 6]); ?>
			</div>

			<div class="col-lg-6">
				<?php echo  $form->field($model, 'manager_review')->textarea(['rows' => 6]);  ?>
			</div>
			
			<div class="col-lg-6">
				<?php echo  $form->field($model, 'suggestion')->textarea(['rows' => 6]);  ?>
			</div>

			<div class="col-lg-6">
        		<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
        	 <?php }?>
			</div>
	</div>
			<div class="row">
				<div class="form-group col-md-12 text-right">
					 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'my-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    			</div>
			</div>
<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>
