<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\BankSummary */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Finances'), 'url' => ['/finance']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Bank Summaries'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class="card">
	<div class="bank-summary-view">
		<h4 class="text-danger">Are you sure you want to delete this item? All related data is deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'bank-summary-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            /*'title',*/
            [
			'attribute' => 'currency_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('currency_id'),
			],
            'amount',
            'day:date',
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
			'attribute' => 'bank_account_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('bank_account_id'),
			],
            'created_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  ?>



<?php 
$form = TActiveForm::begin([
					
						'id'	=> 'bank-summary-form',
						'options'=>[
							'class'=>'row'
						]
						]);?>
						<div class="col-md-12">
<?php echo $form->errorSummary($model);	
?>
</div>
	
		<div class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'bank-summary-form-submit','class' =>'btn btn-success']) ?>

	</div>

    <?php TActiveForm::end(); ?>

		</div>
</div>
 


	<div class="card">
				<div class="card-body">
					<div
						class="bank-summary-panel">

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
