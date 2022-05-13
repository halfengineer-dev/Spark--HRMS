<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Designation */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Employees'), 'url' => ['/employee']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Designations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class="card">
		<div class="designation-view card-body">
			<h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'designation-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            /*'title',*/
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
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
					
						'id'	=> 'designation-form',
						'options'=>[
							'class'=>'row'
						]
						]);?>
						<div class="col-md-12">
						<?php echo $form->errorSummary($model);	 ?>
					</div>
			<div class="col-md-12 mt-2 text-right">
				<?= Html::submitButton('Confirm', ['id'=> 'designation-form-submit','class' =>'btn btn-success']) ?>
  		  </div>
	

    <?php TActiveForm::end(); ?>

		</div>
</div>
 


	<div class="card">
				<div class="card-body">
					<div
						class="designation-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Profiles', 'profiles', 'Profile',$model /*,null,true*/);
	$this->context->addPanel('Activities', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
