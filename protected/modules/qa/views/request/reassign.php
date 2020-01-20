<?php
   use app\base\BasePageHeader;
   use app\components\TActiveForm;
   use yii\helpers\Html;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\qa\models\Request */
   /* @var $form yii\widgets\ActiveForm */
   
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'QA'),
       'url' => [
           '/qa'
       ]
   ];
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Request'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = Yii::t('app', 'Index');
   
   ?>
<div class="wrapper">
  <div class="card">
         <div class="request-index">
            <?php echo  BasePageHeader::widget(['model'=>$model]); ?>
         </div>
      </div>
      <div class="card">
         <div class="content-section clearfix">
            <div class="card-body">
               <?php
                  $form = TActiveForm::begin([
                      // 'layout' => 'horizontal',
                      'id' => 'request-form',
                      'options'=>[
                      	'class'=>'row'
                      ]
                  ]);
                  
                  // echo $form->errorSummary($model);
                  ?>
               <div class="col-md-6 offset-md-3">
                  <?php //echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '', 'disabled' => 'true']) ?>
                  <?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignedOptions(),['disabled' => 'disabled']) ?>
                  <?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignedOptions(), ['prompt' => '']) ?>
                   <div class="form-group text-center">
                  <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'request-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
               </div>
               </div>
              
               <?php TActiveForm::end(); ?>
            </div>
         </div>
      </div>
</div>