<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\select2\Select2;
use app\modules\skill\models\Skill;

/* @var $this yii\web\View */
/* @var $model app\modules\training\models\Skill */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 'layout' => 'horizontal',
						'id'	=> 'skill-form',
						]);
						
						
echo $form->errorSummary($model);	
?>




<?php


    
echo $form->field($model, 'skill_id[]')->widget(Select2::classname(), [
    'data' => \app\modules\training\models\Skill::getSkillOptions($_GET['id']),
        'options' => [
            'placeholder' => 'Select skill ...'
        ],
        'pluginOptions' => [
            'allowClear' => true,
            'multiple' => true
        ]
    ]);
    ?>

	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


	

	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'skill-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
