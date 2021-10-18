<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\Profile;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\Claim */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
    <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'claim-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
<div class="col-md-12">
<?php
echo $form->errorSummary($model);
?>
</div>

	<div class="col-md-9">
	
      <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	 	 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
	 		 		
</div>

	<div class="col-md-3">
 <?php echo $form->field($model, 'benefit_id')->dropDownList($model->getBenefitOptions(), ['prompt' => '']) ?>
 
  <?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d', strtotime('-3 months')),
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		
 <?php echo $form->field($model, 'amount')->textInput()  ?>

<?php if(User::isAdmin() || User::hasDepartment("HR")){?> 
<?php
    $data = User::listData(User::findActive()->andWhere([
        '!=',
        'role_id',
        User::ROLE_ADMIN
    ])
        ->orderBy('full_name ASC')
        ->all());
    echo $form->field($model, 'user_id')->widget(Select2::classname(), [
        'data' => $data,
        'options' => [
            'placeholder' => 'Select User ...'
        ],
        'pluginOptions' => [
            'allowClear' => true
        ]
    ]);
}
?>	
<?php

echo $form->field($model, 'for_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d', strtotime('-3 months')),
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		

</div>
	<div class="col-md-6">
		<div class="card task-conclusion">
			<h3>Guidelines:</h3>
			<div class="card-body">
				<ul class="pl-0">
					<li>Mention title of the claim.</li>
					<li>Mention description of the claim.</li>
					<li>Select benefit.</li>
					<li>Mention claim amount.</li>

				</ul>
			</div>
		</div>
	</div>

	<div class="form-group col-md-12 text-right">
		 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'claim-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	
    <?php TActiveForm::end(); ?>

</div>
