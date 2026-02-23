<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use app\models\User;
use app\modules\travel\models\Request;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Agenda */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_INLINE,
    'id' => 'agenda-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
                  <div class="row">
			<div class="col-md-6">
                    <?php echo $form->field($model, 'location')->textInput(['maxlength' => 255]) ?>
                            
                   </div>
			<div class="col-md-6">
			<?php if (!Yii::$app->request->get('route_id')) { ?>
                     <?php
    echo $form->field($model, 'route_id')->dropDownList(Request::getRouteOptions($model->request_id), [
        'prompt' => 'Select Route'
    ])?>
                            <?php }?> 
                    </div>
		</div>
		<div class="row">
			<div class="col-md-6">
                    <?php echo $form->field($model, 'file')->fileInput()  ?>
                        
                   </div>
			<div class="col-md-6">
                    <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>          
                    </div>
		</div>

	</div>
	<div class="col-md-6">
	               <?php echo  $form->field($model, 'purpose')->widget (TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );?>
                
                           <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>                       
               </div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'agenda-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>