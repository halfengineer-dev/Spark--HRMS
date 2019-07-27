<?php

use app\modules\workflow\widgets\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Permission */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Helpdesks'), 'url' => ['/helpdesk']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Permissions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="permission-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
		
			<div class="col-sm-6">
			<p>
			<strong>Ticket Code: </strong>
				<?= date('Y', strtotime($model->created_on)).":". $model->id?>
			</p>
			<p>
					<strong>CONCLUSION : </strong> <?php echo $model->conclusion;?>  </p> 
						<hr />
					<?php  echo HtmlPurifier::process($model->description);?>
		</div>
		<div class="col-sm-6">
		
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'permission-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            /*'title',*/
            /*'description:html',*/
            [
			'attribute' => 'helpdesk_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('helpdesk_id'),
			],
            [
			'attribute' => 'type_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('type_id'),
			],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'conclusion',
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority('priority_id')
            ],
            'start_date:datetime',
            'end_date:datetime',
            'expired_date:datetime',
            'created_on:datetime',
            [
			'attribute' => 'assign_to_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('assign_to_id'),
			],
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>
</div>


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
						class="permission-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

	<div class=" panel ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

	</div>
</div>
