<?php
   use app\components\useraction\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   use yii\helpers\Html;
   use app\components\TActiveForm;
   /* @var $this yii\web\View */
   /* @var $model app\modules\announcement\models\PostUser */
   
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Announcements'), 'url' => ['/announcement']];
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Post Users'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="post-user-view card-body">
         <h4 class="text-red">Are you sure you want to delete this item? All related data is deleted</h4>
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <?php echo \app\components\TDetailView::widget([
            'id'	=> 'post-user-detail-view',
               'model' => $model,
               'options'=>['class'=>'table table-bordered'],
               'attributes' => [
                   'id',
                   [
            'attribute' => 'announcement_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('announcement_id'),
            ],
                   [
            'attribute' => 'user_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('user_id'),
            ],
                   [
            'attribute' => 'department_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('department_id'),
            ],
                   /*[
            'attribute' => 'state_id',
            'format'=>'raw',
            'value' => $model->getStateBadge(),],*/
                   [
            'attribute' => 'type_id',
            'value' => $model->getType(),
            ],
                   'created_on:datetime',
                   [
            'attribute' => 'created_by_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('created_by_id'),
            ],
               ],
            ]) ?>
         <?php  ?>
         <?php 
            $form = TActiveForm::begin([
            					
            						'id'	=> 'post-user-form',
            						'options'=>[
            							'class'=>'row'
            						]
            						]);?>
         <div class="col-md-12">			
            <?php echo $form->errorSummary($model);	?>
         </div>
         <div class="col-md-12 mt-2 text-center">
            <?= Html::submitButton('Confirm', ['id'=> 'post-user-form-submit','class' =>'btn btn-success']) ?>
         </div>
         <?php TActiveForm::end(); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div
            class="post-user-panel">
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