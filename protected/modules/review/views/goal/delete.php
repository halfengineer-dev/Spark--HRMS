<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */

/*$this->title =  $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Reviews'), 'url' => ['/review']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Goals'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class="card">
<h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
		<div
			class="goal-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'goal-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'title',
            'start_date:date',
            'end_date:date',
            'primary_targets:html',
            'secondary_targets:html',
            'other_targets:html',
            'final_rating',
            'comments:html',
            [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            [
			'attribute' => 'manager_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('manager_id'),
			],
            [
			'attribute' => 'user_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('user_id'),
			],
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
            'created_on:datetime',
        ],
    ]) ?>


<?php  ?>



<?php 
$form = TActiveForm::begin([
					
						'id'	=> 'goal-form',
						]);
						
						
echo $form->errorSummary($model);	
?>

	 <div class="form-group">
		<div
			class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'goal-form-submit','class' =>'btn btn-success']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

		</div>
</div>
 


	<div class="card">
				<div class="card-body">
					<div
						class="goal-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Feedbacks', 'feedbacks', 'Feedback',$model /*,null,true*/);
	$this->context->addPanel('Mies', 'mies', 'My',$model /*,null,true*/);
	$this->context->addPanel('Activities', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
