<?php
use app\components\TGridView;
use app\models\User;
use app\modules\pms\models\Invoice;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Report');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="project-index panel-body">
				<h3><?php echo Yii::t('app','Projects');?></h3>
			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-heading">
				Total Amount
			</div>
			<div class="panel-body">
				<div class="">
					
					 <?php // TODO : start here ?>
					Projected Invoices ( USD ): <?php echo Invoice::getProjectedTotal();?><br>
					Expected Invoices ( USD ):<?php echo Invoice::getExpextedTotal();?><br>
				</div>
				<div class="content-section clearfix">
		<?php Pjax::begin(['id'=>'project-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'headerRowOptions' => [
            'name' => 'Total Amount'
        ],
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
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
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            [
                'attribute' => 'progress_id',
                'value' => function ($data) {
                    return $data->progress_id;
                }
            ],
            [
                'header' => '<a>Performance</a>',
                'value' => function ($data) {
                    return $data->getPerformance();
                }
            ],
            [
                'header' => '<a>Total Hours</a>',
                'value' => function ($data) {
                    return $data->getTotalTime();
                }
            ],
            [
                'header' => '<a>Open Task</a>',
                'value' => function ($data) {
                    return $data->getOpenTasksCount();
                }
            ],
            [
                'attribute' => 'planned_end_date',
                // 'type' => 'timeago',
                'filter' => false
            ],
            [
                'header' => '<a>All (USD)</a>',
                'filter' => false,
                'value' => function ($data) {

                    return $data->getAllMilestone();
                }
            ],
            [
                'header' => '<a>unPaid (USD)</a>',
                'filter' => false,
                'value' => function ($data) {

                    return $data->getAllMilestone() - $data->getPaidInvoices();
                }
            ],
            [
                'header' => '<a>Expected (USD)</a>',
                'filter' => false,
                'value' => function ($data) {

                    return $data->getPendingInvoices();
                }
            ],
            [
                'header' => '<a>Releases</a>',
                'filter' => false,
                'value' => function ($data) {
                    return $data->getReleaseCount();
                }
            ],
            User::hasRole('Manager') ? [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ] : [
                'class' => 'app\components\TActionColumn',
                'template' => '{view}',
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

</div>

