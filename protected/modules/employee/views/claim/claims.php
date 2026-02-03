<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\search\Claim */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employee'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Claims'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="claim-index">
				<?=\app\components\PageHeader::widget();?>
				</div>

	</div>
	<div class="card">
		<header class="card-header">   <?php

echo strtoupper(Yii::$app->controller->action->id);
?> </header>
		<div class="card-body">
			<div class="content-section">
    <?php

    Pjax::begin([
        'id' => 'claim-pjax-grid'
    ]);
    ?>
      <?php
    echo TGridView::widget([
        'id' => 'claim-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'benefit_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('benefit_id');
                }
            ],
            'date:date',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            'amount',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view}'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>

</div>
		</div>
	</div>
</div>

