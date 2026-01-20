<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\modules\pms\models\ProjectStatus;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\ProjectStatus */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">

		<div class="project-status-view card-body">
			<h2>
			<?php echo Yii::t('app','Pending Project Status')?>
			
			</h2>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
<?php Pjax::begin(['id'=>'project-status-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-status-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            'date:date',
            /* 'release_info:html',*/
            /* 'work_done:html',*/
            /* 'work_pending:html',*/
            'workTime',
            [
                'attribute' => 'depends_on',
                'format' => 'raw',
                'value' => function ($data) {
                    $count = $data->getPendingApproval()->count();

                    return Html::a($count, Url::toRoute([
                        '/pms/team/project-status',
                        'ProjectStatus[state_id]' => ProjectStatus::STATE_SUBMITTED
                    ]));
                }
            ],
                
            /* 'rate',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
         /*    [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ], */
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
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
		</div>
	</div>
</div>
