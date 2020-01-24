<?php
   use app\modules\comment\widgets\CommentsWidget;
   use app\modules\workflow\widgets\UserAction;
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\Vendor */
   
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Finances'), 'url' => ['/finance']];
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Vendors'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <div
         class="vendor-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
      	<div class="row">
         <div class="col-md-6">
          <div class="card-header"><h4> Description :</h4></div>
           <div class="card-body">
           <?php  echo $model->description;?>
            </div>
    
        </div>
         <div class="col-md-6">
            <?php echo \app\components\TDetailView::widget([
               'id'	=> 'vendor-detail-view',
                  'model' => $model,
                  'options'=>['class'=>'table table-bordered'],
                  'attributes' => [
                      'id',
                      /*'title',*/
                      'full_name',
                      'contact_no',
                      //'email:email',
                      /*'description:html',*/
                      [
               'attribute' => 'type_id',
               'format'=>'raw',
               'value' => $model->getRelatedDataLink('type_id'),
               ],
                      /*[
               'attribute' => 'state_id',
               'format'=>'raw',
               'value' => $model->getStateBadge(),],*/
                      'created_on:datetime',
                      [
               'attribute' => 'created_by_id',
               'format'=>'raw',
               'value' => $model->getRelatedDataLink('created_by_id'),
               ],
                  ],
               ]) ?>
         </div>
     </div>
        
      </div>
   </div>
    <?php       echo UserAction::widget ( [
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions ()
            ] );
            ?>
   <div class="card">
      <div class="card-body">
         <div
            class="vendor-panel">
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