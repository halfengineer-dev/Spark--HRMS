<?php
   use app\modules\comment\widgets\CommentsWidget;
   use app\modules\workflow\widgets\UserAction;
   use yii\helpers\HtmlPurifier;
   /* @var $this yii\web\View */
   /* @var $model app\modules\company\models\Identity */
   
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['/company']];
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Identities'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = (string)$model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="identity-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div class="row">
            <div class="col-md-6">
               <p>
                  <strong>CONTENT : </strong><?php echo HtmlPurifier::process($model->content);?>
               </p>
            </div>
            <div class="col-md-6">
               <?php echo \app\components\TDetailView::widget([
                  'id'	=> 'identity-detail-view',
                     'model' => $model,
                     'options'=>['class'=>'table table-bordered'],
                     'attributes' => [
                         'id',
                         //'registration_no',
                         'registration_date:date',
                         'pan',
                         'gst',
                         'pf_no',
                         'esi',
                         'domain',
                         'website',
                         [
                  'attribute' => 'type_id',
                  'value' => $model->getType(),
                  ],
                         /*[
                  'attribute' => 'state_id',
                  'format'=>'raw',
                  'value' => $model->getStateBadge(),],*/
                         'created_on:datetime',
                         [
                  'attribute' => 'company_id',
                  'format'=>'raw',
                  'value' => $model->getRelatedDataLink('company_id'),
                  ],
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
   <?php	echo UserAction::widget ( [
      'model' => $model,
      'attribute' => 'state_id',
      'states' => $model->getStateOptions ()
      ] );
      ?>
   <div class="card">
      <div class="card-body">
         <div
            class="identity-panel">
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