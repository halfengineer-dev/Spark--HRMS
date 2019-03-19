<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Company */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['/company']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">
<div class="text-center">
		<h2>Are you sure you want to delete this item? All related data is deleted</h2></div>
		<div
			class="company-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'company-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            /*'title',*/
            'legal_name',
            'logo_file',
            'address',
            'country',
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
					
						'id'	=> 'company-form',
						]);
						
						
echo $form->errorSummary($model);	
?>

	 <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'company-form-submit','class' =>'btn btn-success']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

		</div>
</div>
 


	<div class=" panel ">
				<div class=" panel-body ">
					<div
						class="company-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('AssetDevices', 'assetDevices', 'AssetDevice',$model /*,null,true*/);
	$this->context->addPanel('Banks', 'banks', 'Bank',$model /*,null,true*/);
	$this->context->addPanel('Branches', 'branches', 'Branch',$model /*,null,true*/);
	$this->context->addPanel('Contacts', 'contacts', 'Contact',$model /*,null,true*/);
	$this->context->addPanel('Entities', 'entities', 'Identity',$model /*,null,true*/);
	$this->context->addPanel('EmployeeProfiles', 'employeeProfiles', 'EmployeeProfile',$model /*,null,true*/);
	$this->context->addPanel('FinanceExpenses', 'financeExpenses', 'FinanceExpense',$model /*,null,true*/);
	$this->context->addPanel('FinanceIncomes', 'financeIncomes', 'FinanceIncome',$model /*,null,true*/);
	$this->context->addPanel('FinanceProjections', 'financeProjections', 'FinanceProjection',$model /*,null,true*/);
	$this->context->addPanel('PmsClients', 'pmsClients', 'PmsClient',$model /*,null,true*/);
	$this->context->addPanel('PmsProjects', 'pmsProjects', 'PmsProject',$model /*,null,true*/);
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
