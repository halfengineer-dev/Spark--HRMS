<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Request */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Travels'), 'url' => ['/travel']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Requests'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>
<div class="wrapper">
   <div class="card">
      <div class="request-view card-body">
         <h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         <?php echo \app\components\TDetailView::widget([
         'id'	=> 'request-detail-view',
         'model' => $model,
         'options'=>['class'=>'table table-bordered'],
         'attributes' => [
                     'id',
            'name',
            'destination',
            'travel_date:date',
            'return_date:date',
            'mode',
            [
            			'attribute' => 'employee_id',
            			'format'=>'raw',
            			'value' => $model->getRelatedDataLink('employee_id'),
            			],
            'purpose:html',
            'conclusion:html',
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
            			'attribute' => 'type_id',
            			'format'=>'raw',
            			'value' => $model->getRelatedDataLink('type_id'),
            			],
            'created_on:datetime',
            'updated_on:datetime',
            [
            			'attribute' => 'created_by_id',
            			'format'=>'raw',
            			'value' => $model->getRelatedDataLink('created_by_id'),
            			],
         ],
         ]) ?>
         <?php  ?>
         <?php          $form = TActiveForm::begin([
         'id'	=> 'request-form',
         'options'=>[
         'class'=>'row'
         ]
         ]);
         echo $form->errorSummary($model);	
         ?>         <div class="col-md-12 text-end">
            <?= Html::submitButton('Confirm', ['id'=> 'request-form-submit','class' =>'btn btn-success']) ?>
         </div>
         <?php TActiveForm::end(); ?>
      </div>
   </div>
      <div class="card">
      <div class="card-body">
         <div
            class="request-panel">
            <?php
            $this->context->startPanel();
                        $this->context->addPanel('Accomodations', 'accomodations', 'Accomodation',$model /*,null,true*/);
                        $this->context->addPanel('Agendas', 'agendas', 'Agenda',$model /*,null,true*/);
                        $this->context->addPanel('Bookings', 'bookings', 'Booking',$model /*,null,true*/);
                        $this->context->addPanel('Events', 'events', 'Event',$model /*,null,true*/);
                        $this->context->addPanel('Expenses', 'expenses', 'Expense',$model /*,null,true*/);
                        $this->context->addPanel('Participants', 'participants', 'Participant',$model /*,null,true*/);
                        $this->context->addPanel('Routes', 'routes', 'Route',$model /*,null,true*/);
                        $this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);
                        $this->context->endPanel();
            ?>
         </div>
      </div>
   </div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>