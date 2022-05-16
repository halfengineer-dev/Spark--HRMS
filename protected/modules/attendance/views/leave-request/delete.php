<?php
   use app\components\useraction\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   use yii\helpers\Html;
   use app\components\TActiveForm;
   /* @var $this yii\web\View */
   /* @var $model app\modules\attendance\models\LeaveRequest */
   
   /*$this->title =  $model->label() .' : ' . $model->id; */
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Leave Requests'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="leave-request-view card-body">
         <h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <?php echo \app\components\TDetailView::widget([
            'id'	=> 'leave-request-detail-view',
               'model' => $model,
               'options'=>['class'=>'table table-bordered'],
               'attributes' => [
                   'id',
                   'start_date:html',
                   'end_date:datetime',
                   'is_halfday:boolean',
                   'is_shortleave',
                   [
            'attribute' => 'type_id',
            'value' => $model->getType(),
            ],
                   /*'description:html',*/
                   [
            'attribute' => 'state_id',
            'format'=>'raw',
            'value' => $model->getStateBadge(),],
                   'created_on:datetime',
                   [
            'attribute' => 'created_by_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('created_by_id'),
            ],
               ],
            ]) ?>
         <?php  echo $model->description;?>
         <?php 
            $form = TActiveForm::begin([
            					
            						'id'	=> 'leave-request-form',
                        'options'=>[
                          'class'=>'row'
                        ]
            						]);?>
                        <div class="col-md-12">
                        <?php echo $form->errorSummary($model);	?>
                      </div>
     
            <div class="col-md-12 text-center mt-2">
               <?= Html::submitButton('Confirm', ['id'=> 'leave-request-form-submit','class' =>'btn btn-success']) ?>
           
         </div>
         <?php TActiveForm::end(); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div
            class="leave-request-panel">
            <?php
               $this->context->startPanel();
               	$this->context->addPanel('Activities', 'feeds', 'Feed',$model /*,null,true*/);
               
               $this->context->endPanel();
               ?>
         </div>
      </div>
   </div>
   <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>