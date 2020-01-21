<?php
   use app\components\TActiveForm;
   use app\modules\comment\widgets\CommentsWidget;
   use yii\helpers\Html;
   /* @var $this yii\web\View */
   /* @var $model app\modules\attendance\models\Holiday */
   
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Attendances'),
       'url' => [
           '/attendance'
       ]
   ];
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Holidays'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = (string) $model;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="holiday-view card-body">
         <h4 class="text-danger">Are you sure you want to delete this item? All related data is
            deleted
         </h4>
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <?php
            echo \app\components\TDetailView::widget([
                'id' => 'holiday-detail-view',
                'model' => $model,
                'options' => [
                    'class' => 'table table-bordered'
                ],
                'attributes' => [
                    'id',
                    'day:date',
                    /*'title',*/
                    'is_working:boolean',
                    /*[
            'attribute' => 'state_id',
            'format'=>'raw',
            'value' => $model->getStateBadge(),],*/
                    [
                        'attribute' => 'type_id',
                        'value' => $model->getType()
                    ],
                    'created_on:datetime',
                    [
                        'attribute' => 'created_by_id',
                        'format' => 'raw',
                        'value' => $model->getRelatedDataLink('created_by_id')
                    ]
                ]
            ])?>
         <?php  ?>
         <?php
            $form = TActiveForm::begin([
            
                'id' => 'holiday-form',
                'options'=>[
                  'class'=>'row'
                ]
            ]);
            ?>
            <div class="col-md-12">
            <?php echo $form->errorSummary($model); ?>
          </div>
         
            <div class="col-md-12 text-center mt-2">
               <?= Html::submitButton('Confirm', ['id'=> 'holiday-form-submit','class' =>'btn btn-success']) ?>
            </div>
         
         <?php TActiveForm::end(); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <div class="holiday-panel">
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