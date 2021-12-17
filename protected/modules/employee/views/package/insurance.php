<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\HealthCard $searchModel
 */
/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\search\Package */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Insurance');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="package-index">
			<?=  \app\components\PageHeader::widget(['title' => 'Insurance Users']); ?>
		</div>

	</div>
	<div class="card">
		<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">
				

<?php Pjax::begin(['id'=>'health-card-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'health-card-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
            'company',
            'card',
            [
                'label' => 'Insurance Amount',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->package->insurance;
                }
            ],
            'expiring_on:date',
//             [
//                 'attribute' => 'created_by_id',
//                 'format' => 'raw',
//                 'value' => function ($data) {
//                     return $data->getRelatedDataLink('created_by_id');
//                 }
//             ],
            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
			</div>
		</div>
	</div>
</div>
