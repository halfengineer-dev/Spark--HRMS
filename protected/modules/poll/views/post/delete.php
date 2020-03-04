<?php
   use app\components\useraction\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   use yii\helpers\Html;
   use app\components\TActiveForm;
   /* @var $this yii\web\View */
   /* @var $model app\modules\poll\models\Post */
   
   /*$this->title =  $model->label() .' : ' . $model->id; */
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Posts'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
      <div
         class="post-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <?php echo \app\components\TDetailView::widget([
            'id'	=> 'post-detail-view',
               'model' => $model,
               'options'=>['class'=>'table table-bordered'],
               'attributes' => [
                   'id',
                   'question',
                   'option_1',
                   'option_2',
                   'option_3',
                   'option_4',
                   'option_5',
                   [
            'attribute' => 'state_id',
            'format'=>'raw',
            'value' => $model->getStateBadge(),],
                   [
            'attribute' => 'type_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('type_id'),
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
            					
            						'id'	=> 'post-form',
            						'options'=>[
            							'class'=>'row'
            						]
            						]);
            						?>
         <div class="col-md-12">
            <?php
               echo $form->errorSummary($model);	
               ?>
         </div>
         <div
            class="col-md-12 mt-2 text-right">
            <?= Html::submitButton('Confirm', ['id'=> 'post-form-submit','class' =>'btn btn-success']) ?>
         </div>
         <?php TActiveForm::end(); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div
            class="post-panel">
            <?php
               $this->context->startPanel();
               	$this->context->addPanel('Responses', 'responses', 'Response',$model /*,null,true*/);
               	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);
               
               $this->context->endPanel();
               ?>
         </div>
      </div>
   </div>
   <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>