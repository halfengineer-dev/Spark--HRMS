<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Profile $searchModel
 */

?>

<div class="wrapper">
	<div class="card">
		<header class="card-header">  
		 <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">
				
				<?php Pjax::begin(['id'=>'profile-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'profile-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'full_name',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getDesignationOptions() : null,
                'value' => function ($data) {
                    return isset($data->currentPackage) ? $data->currentPackage->designation : '';
                }
            ],
            /* 'job_description:html',*/
            'joining_date:date',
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
                'attribute' => 'company_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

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

