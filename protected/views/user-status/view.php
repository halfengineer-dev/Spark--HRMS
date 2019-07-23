<?php
use app\base\TPageHeader;
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\models\UserStatus */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', ''),
    'url' => [
        '/'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'User Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="user-status-view panel-body">
			<?php echo  TPageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'user-status-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'date:date',
            'workTime',
            'extraTime',
            'finalTime',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>

				<div class="col-md-4">
				<h4>Work Done</h4>
				<p>
				<?php
    echo $model->work_done;
    ?>
				</p>
			</div>
			<div class="col-md-4">
				<h4>Extra Work</h4>
				<p>
				<?php

    echo $model->extra_work;
    ?>
				</p>
			</div>
			<div class="col-md-4">
				<h4>Work Pending</h4>
				<p>
				<?php

    echo $model->work_pending;
    ?>
				</p>
			</div>
<?php  ?>


		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
	</div>



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="user-status-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */
);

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
