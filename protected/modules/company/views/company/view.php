<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Company */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['/company']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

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


		<?php				echo UserAction::widget ( [
						'model' => $model,
						'attribute' => 'state_id',
						'states' => $model->getStateOptions ()
				] );
				?>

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
