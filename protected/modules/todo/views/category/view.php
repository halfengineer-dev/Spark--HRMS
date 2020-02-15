<?php
   use app\components\useraction\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   /* @var $this yii\web\View */
   /* @var $model app\modules\todo\models\Category */
   
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'TODO'), 'url' => ['/todo/task']];
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Categories'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <?=  \app\components\PageHeader::widget(['model' => $model]); ?>
   </div>
   <div class="card">
      <div class="driver-view card-body">
         <?php echo \app\components\TDetailView::widget([
            'id'	=> 'category-detail-view',
               'model' => $model,
               'options'=>['class'=>'table table-bordered'],
               'attributes' => [
                   'id',
                   'title',
                   'created_on:datetime',
                   [
            'attribute' => 'created_by_id',
            'format'=>'raw',
            'value' => $model->getRelatedDataLink('created_by_id'),
            ],
               ],
            ]) ?>
         <?php  ?>
         <?php				echo UserAction::widget ( [
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions ()
            ] );
            ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div
            class="category-panel student-view">
            <?php
               $this->context->startPanel();
               	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model);
               
               $this->context->endPanel();
               ?>
         </div>
      </div>
   </div>
   <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>