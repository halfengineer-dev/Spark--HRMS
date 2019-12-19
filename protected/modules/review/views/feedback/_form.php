<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Feedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'feedback-form'
    ]);

    echo $form->errorSummary($model);
    ?>

<div class="col-md-6">
		 <?php echo $form->field($model,'goal_id')->dropDownList($model->getGoalOptions(),['prompt' => '','disabled' => 'disabled'])->label('Review Goal') ?>
         <?php echo  $form->field($model, 'training_required')->textarea(['rows' => 6]);  ?>
	     <?php echo $form->field($model, 'others')->textarea(['rows' => 6]);  ?>

	 	
	</div>
	<div class="col-md-6">
	 <?php echo  $form->field($model, 'comment')->textarea(['rows' => 6]);  ?>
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
    echo $form->field($model, 'skill')->widget(RangeInput::classname(), [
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
    echo $form->field($model, 'hardwork')->widget(RangeInput::classname(), [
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
    echo $form->field($model, 'rating')->widget(RangeInput::classname(), [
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
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>
	 			</div>




	<div class="form-group">
		<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
