<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Package */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Packages'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="package-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'package-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('employee_id')
            ],
            'basic',
            'pf',
            'hra',
            'esi',
            'others',
            'pt',
            'conveyance_allowance',
            'tds',
            'medical',
            'loyalty_bonus',
            'gross',
            'insurance',
            'gratuity',
            'totalDeductions',

            // 'ctc',

            'in_hand',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            'employer_pf',
            'created_on:datetime',
            'employer_esi',
            [
                'attribute' => 'type_id',
                'value' => function ($data) {
                    return $data->getType();
                }
            ]
            /*
         * [
         * 'attribute' => 'type_id',
         * 'value' => $model->getType(),
         * ],
         */
            /*
         * [
         * 'attribute' => 'state_id',
         * 'format'=>'raw',
         * 'value' => $model->getStateBadge(),],
         */
            /*
         * [
         * 'attribute' => 'type_id',
         * 'value' => $model->getType(),
         * ],
         *
         */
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
		<div class=" panel-body ">
			<div class="package-panel">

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
		<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	</div>
</div>
