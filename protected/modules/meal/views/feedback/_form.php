<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;
/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Feedback */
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
<div class="col-md-6 offset-md-3">

<?php echo $form->field($model, 'record_id')->dropDownList($model->getRecordOptions(), ['disabled' => true]);?>
                                	 <?php
                                echo $form->field($model, 'main_course')->widget(RangeInput::classname(), [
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
                                	 <?php
                                echo $form->field($model, 'breads')->widget(RangeInput::classname(), [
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
                                	 <?php
                                echo $form->field($model, 'dessert')->widget(RangeInput::classname(), [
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
                                	 <?php
                                echo $form->field($model, 'availability')->widget(RangeInput::classname(), [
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
                          <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
                              <?php /* echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>            <div class="col-md-12 text-center">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
</div>