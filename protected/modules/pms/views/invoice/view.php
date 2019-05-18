<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Invoice */

/*$this->title =  $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Invoices'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="invoice-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'invoice-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'amount',
            [
			'attribute' => 'currency_type_id',
			'value' => $model->getCurrencyType(),
			],
            'gst',
            'invoiced_on:date',
            'paid_on:datetime',
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
            /*'description:html',*/
            [
			'attribute' => 'project_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('project_id'),
			],
            [
                'attribute' => 'milestone_id',
                'value' => $model->getMilestoneType(),
            ],
            [
			'attribute' => 'client_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('client_id'),
			],
            [
                'attribute' => 'company_id',
                'value' => $model->getCompanyType(),
            ],
            'created_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  echo $model->description;?>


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
						class="invoice-panel">

<?php
$this->context->startPanel();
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
