<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Skill */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Skills'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="skill-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'skill-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
           /* [
			'attribute' => 'employee_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('employee_id'),
			],*/
             [
                'attribute' => 'skill_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('skill_id')
            ],
            'level_id',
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



	<div class="card">
		<div class="card-body">
			<div class="skill-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->addPanel('Profiles', 'profile', 'Profile', $model, null, false);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
