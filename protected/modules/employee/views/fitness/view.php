<?php

use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Fitness */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Employees'), 'url' => ['/employee']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Fitnesses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="fitness-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'fitness-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            [
                'attribute' => 'blood_group',
                'value' => $model->getBlood(),
            ],
            'allergic_to',
            'bp',
            'sugar',
            'eyesight_left',
            'eyesight_right',
            'disability',
            'major_illness',
            /* [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			], */
           /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            [
			'attribute' => 'employee_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('employee_id'),
			],
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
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
						class="fitness-panel">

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
