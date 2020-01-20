<?php

use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\VendorType */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Finances'), 'url' => ['/finance']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Vendor Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class="card">

		<div
			class="vendor-type-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'vendor-type-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered table-striped'],
        'attributes' => [
            'id',
            /*'title',*/
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  ?>

</div>
</div>
 
<?php				echo UserAction::widget ( [
						'model' => $model,
						'attribute' => 'state_id',
						'states' => $model->getStateOptions ()
				] );
				?>

	<div class="card">
				<div class="card-body">
					<div
						class="vendor-type-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Vendors', 'vendors', 'Vendor',$model /*,null,true*/);
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
