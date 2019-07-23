<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use app\modules\payroll\models\Item;

/* @var $this yii\web\View */
/* @var $model app\modules\payroll\models\Item */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'item-form'
    ]);

    //echo $form->errorSummary($model);
    ?>
		
		<?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
		
		 <?php //echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php

echo $form->field($model, 'month')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d', strtotime('+30 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		


		 <?php //echo $form->field($model, 'amount')->textInput() ?>
	 		


		 <?php //echo $form->field($model, 'head_id')->dropDownList($model->getHeadOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php //echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 
		 
		 
		 
		 
		 <table class="table table-responsive">

		<thead>
			<tr>
				<th>HEAD NAME</th>
				<th>HEAD TYPE</th>
				<th>AMOUNT</th>
			</tr>
		</thead>

		<tbody>
	 	
	 		<?php
    
    foreach ($model->getHeadOptions() as $key => $value) {
        ?>
	 		
	 		<tr>
				<td><?php echo $value;?></td>
				<td><?= Html::DropDownList('Item[heads]['.$key.'][type_id]', 'type_id[]',$model->getTypeOptions(),['prompt' => '--Select Head Type--']);?></td>
				<td><?= Html::TextInput('Item[heads]['.$key.'][amount]', '',['placeholder' => 'Amount']);?></td>

			</tr> 
			
			
			
	 		<?php }
	 		?>
	 		
	 	</tbody>

	</table>
		 
		 
		 
		 
		 
	 		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
