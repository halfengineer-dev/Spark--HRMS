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

	
		 <?php

echo $form->field($model, 'month_year')->widget(yii\jui\DatePicker::class, [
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
	 		
         <?php echo  /* $form->field($model, 'training_required')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ $form->field($model, 'training_required')->textarea(['rows' => 6]);  ?>
	 	
         <?php echo  /* $form->field($model, 'others')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ $form->field($model, 'others')->textarea(['rows' => 6]);  ?>
	 		
		 
	 		
		 <?php echo  /* $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ $form->field($model, 'comment')->textarea(['rows' => 6]);  ?>
	 		


		

	</div>
	<div class="col-md-6">

		<?php
echo $form->field($model, 'manegerial_ability')->widget(RangeInput::classname(), [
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
    // 'addon' => ['append' => ['content' => '<i class="fas fa-star"></i>']]
]);
?>
	
		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		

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
	 		
		 <?php //echo $form->field($model, 'goal_id')->dropDownList($model->getGoalOptions(), ['prompt' => '']) ?>
	 		
		 <?php //echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => ''])  ?>
	 		
		 <?php //echo $form->field($model, 'department_id')->dropDownList($model->getDepartmentOptions(), ['prompt' => ''])  ?>
	 		
		
		 
		 <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>
	 			</div>


	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
