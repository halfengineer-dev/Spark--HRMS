<?php
use app\components\TActiveForm;
use app\models\User;
use app\models\search\UserStatus as UserStatusSearch;
use kartik\range\RangeInput;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Feedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
      <?php echo strtoupper(Yii::$app->controller->action->id); ?>
 </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'feedback-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">
    <?php

    echo $form->errorSummary($model);
    ?></div>
<div class="col-md-3">
 <?php echo $form->field($model,'goal_id')->dropDownList($model->getGoalOptions(),['prompt' => '','disabled' => 'disabled'])->label('Review Goal') ?>
         <?php echo $form->field($model,'manager_id')->dropDownList($model->goal->getManagerOptions(),['prompt' => '','disabled' => 'disabled'])->label('Manager') ?>
              <?php echo $form->field($model,'department_id')->dropDownList($model->getDepartmentOptions(),['prompt' => '','disabled' => 'disabled'])->label('Department') ?>

				
       </div>       
	<div class="col-md-5">
        
         <?php echo $form->field($model,'training_required')->textarea(['rows' => 6]);  ?>
         <?php echo $form->field($model,'others')->textarea(['rows' => 6]);  ?>
         <?php echo  $form->field($model, 'comment')->textarea(['rows' => 6]);  ?>
  <?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>
    </div>



	<div class="col-md-4">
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
            <div class="col-lg-12">
		 <?php
        $searchModel = new UserStatusSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            't.created_by_id' => $model->goal->user->id
        ]);
        $dataProvider->query->andFilterWhere([
            'between',
            'DATE(t.date)',
            $model->goal->start_date,
            $model->goal->end_date
        ]); 
        
        ?>
        <?php
        echo $this->render('@app/views/user-status/learn_today', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
				</div>	
				

	<div class="form-group col-md-12  text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
 
    <?php TActiveForm::end(); ?>

</div>
