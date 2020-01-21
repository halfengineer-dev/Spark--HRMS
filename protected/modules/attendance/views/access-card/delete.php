<?php
   use app\components\useraction\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   use yii\helpers\Html;
   use app\components\TActiveForm;
   /* @var $this yii\web\View */
   /* @var $model app\modules\attendance\models\AccessCard */
   
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Attendances'), 'url' => ['/attendance']];
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Access Cards'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="access-card-view card-body">
         <h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <?php echo \app\components\TDetailView::widget([
            'id'	=> 'access-card-detail-view',
               'model' => $model,
               'options'=>['class'=>'table table-bordered'],
               'attributes' => [
                   'id',
                   [
            'attribute' => 'user_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('user_id'),
            ],
                   'card_id',
                   'issue_date:date',
                   'valid_till:date',
                   /*[
            'attribute' => 'state_id',
            'format'=>'raw',
            'value' => $model->getStateBadge(),],*/
                   [
            'attribute' => 'type_id',
            'value' => $model->getType(),
            ],
                   'created_on:datetime',
                   'created_by_id',
               ],
            ]) ?>
         <?php  ?>
         <?php 
            $form = TActiveForm::begin([
            					
            						'id'	=> 'access-card-form',
            						'options'=>[
            							'class'=>'row'
            						]
            						]);
            						
            	?>
            	<div class="col-md-12">
            	<?php					
            echo $form->errorSummary($model);	
            ?></div>
      
            <div class="col-md-12 text-center mt-2">
               <?= Html::submitButton('Confirm', ['id'=> 'access-card-form-submit','class' =>'btn btn-success']) ?>
            </div>
       
         <?php TActiveForm::end(); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div
            class="access-card-panel">
            <?php
               $this->context->startPanel();
               	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);
               
               $this->context->endPanel();
               ?>
         </div>
      </div>
   </div>
   <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>