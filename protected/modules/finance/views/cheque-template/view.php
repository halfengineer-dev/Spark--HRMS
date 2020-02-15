<?php
   use app\modules\workflow\widgets\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\ChequeTemplate */
   
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Finances'),
       'url' => [
           '/finance'
       ]
   ];
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Cheque Templates'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = (string) $model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="cheque-template-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card ">
      <div class="card-body">
        <div class="row">
         <div class="col-md-12">
            <?php
               echo \app\components\TDetailView::widget([
                   'id' => 'cheque-template-detail-view',
                   'model' => $model,
                   'options' => [
                       'class' => 'table table-bordered'
                   ],
                   'attributes' => [
                       'id',
                       /*'title',*/
                       'content_file',
                       [
                           'attribute' => 'type_id',
                           'value' => $model->getType()
                       ],
                       /*[
                       'attribute' => 'state_id',
                       'format'=>'raw',
                       'value' => $model->getStateBadge(),],*/
                       'created_on:datetime',
                       [
                           'attribute' => 'created_by_id',
                           'format' => 'raw',
                           'value' => $model->getRelatedDataLink('created_by_id')
                       ]
                   ]
               ])?>
         </div>
       </div>
         <?php  echo $model->content;?>
         
      </div>
   </div>
   <?php
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
            ?>
   <div class="card">
      <div class="card-body">
         <div class="cheque-template-panel">
            <?php
               $this->context->startPanel();
               $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
               
               $this->context->endPanel();
               ?>
         </div>
      </div>
   </div>
         <?php echo CommentsWidget::widget(['model'=>$model]); ?>
    </div>