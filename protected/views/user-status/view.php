<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\base\TPageHeader;
/* @var $this yii\web\View */
/* @var $model app\models\UserStatus */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', ''), 'url' => ['/']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="user-status-view panel-body">
			<?php echo  TPageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'user-status-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'date:date',
            'work_done:html',
            'work_pending:html',
            [
                'attribute' => 'work_time',
                'format' => 'raw',
                'value' => $model->convert_seconds($model->work_time)
            ],            
            'extra_work:html',
            [
                'attribute' => 'extra_time',
                'format' => 'raw',
                'value' => $model->convert_seconds($model->extra_time)
            ],
            [
                'attribute' => 'final_time',
                'format' => 'raw',
                'value' => $model->convert_seconds($model->final_time)
            ],
            [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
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
						class="user-status-panel">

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
