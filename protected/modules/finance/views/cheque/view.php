<?php
   use app\modules\workflow\widgets\UserAction;
   use app\modules\comment\widgets\CommentsWidget;
   use yii\helpers\Html;
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\Cheque */
   
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Finances'),
       'url' => [
           '/finance'
       ]
   ];
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Cheque'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = (string) $model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="cheque-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div class="row">
            <div class="col-md-4">
               <?php
                  echo Html::img($model->getImageUrl(), [
                      'class' => 'img-fluid',
                      'alt' => $model,
                      'width' => '200',
                      'height' => '200'
                  ])?>
               <?php  echo $model->content;?>
            </div>
            <div class="col-md-8">
               <?php
                  echo \app\components\TDetailView::widget([
                      'id' => 'cheque-detail-view',
                      'model' => $model,
                      'options' => [
                          'class' => 'table table-bordered'
                      ],
                      'attributes' => [
                          'id',
                          'issued_to',
                          'amount',
                          'is_payee:boolean',
                          [
                              'attribute' => 'expense_id',
                              'format' => 'raw',
                              'value' => $model->getRelatedDataLink('expense_id')
                          ],
                          'date:date',
                          /*'content:html',*/
                          'check_no',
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
                              'attribute' => 'company_id',
                              'format' => 'raw',
                              'value' => $model->getRelatedDataLink('company_id')
                          ],
                          [
                              'attribute' => 'created_by_id',
                              'format' => 'raw',
                              'value' => $model->getRelatedDataLink('created_by_id')
                          ]
                      ]
                  ])?>
            </div>
         </div>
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
         <div class="cheque-panel">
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