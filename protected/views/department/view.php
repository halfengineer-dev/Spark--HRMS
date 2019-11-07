<?php
use app\modules\comment\widgets\CommentsWidget;
use app\base\BasePageHeader;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\models\Department */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Departments'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="department-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'department-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'title',
            'email:email',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getType()
            ],
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
            ],
            [
                'attribute' => 'users',
                'format' => 'raw',
                'value' => $model->getUsers()->count()
            ],
            'created_on:datetime'
        ]
    ])?>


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

		<div class="department-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Users', 'users', 'User', $model);
$this->context->addPanel('TrainingSessions', 'trainingSessions', 'Session', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>

	</div>

	<div class=" panel ">
<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
</div>
