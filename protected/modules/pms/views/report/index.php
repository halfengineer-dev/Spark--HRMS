<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\pms\models\Platform;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheetItem;
use yii\bootstrap\Progress;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\modules\pms\models\Milestone;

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
	<div class="card">

		<header class="card-header"> <?php echo Yii::t('app','Projects Report');?> </header>

		<div class="project-index card-body">

			<div class="mb-20">
		<?php
$form = TActiveForm::begin([
    'action' => [
        '/' . Yii::$app->controller->route,
        'id' => $client_id
    ],
    'method' => "GET",
    'options' => [
        'class' => 'row'
    ]
]);
?>
<div class="col">
					<label>Milestone Type</label>
            <?php
            echo Html::dropDownList('milestone_type', Html::encode($milestone_type), (Milestone::getTypeOptions()), [
                'prompt' => '---Select Milestone Type---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
				<div class="col">
					<label>Manager</label>
            <?php
            echo Html::dropDownList('manager_id', Html::encode($manager_id), (Project::getManagerOptions()), [
                'prompt' => '---Select Manager---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>


				<div class="col">
					<label>Platform</label>
            <?php
            echo Html::dropDownList('platform_id', Html::encode($platform_id), ArrayHelper::map(Platform::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Platform---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
				<div class="col">
					<label>Priority</label>
            <?php
            echo Html::dropDownList('priority_id', Html::encode($priority_id), Project::getPriorityOptions(), [
                'prompt' => '---Select Priority---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
				<div class="col">
					<label>Lock</label>
            <?php
            echo Html::dropDownList('is_lock', Html::encode($is_lock), Project::getLockOptions(), [
                'prompt' => '---Select Lock---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
<?php TActiveForm::end(); ?>
  
</div>

			<div class="content-section">
		<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id'=>'project-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'headerRowOptions' => [
            'name' => 'Total Amount'
        ],
        'rowOptions' => function ($model, $index, $widget, $grid) {
            if ($model->getPerformance() < 50)
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'lesshour',
                    'data-url' => $model->getUrl()
                ];
            else
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'normal',
                    'data-url' => $model->getUrl()
                ];
        },
        'showFooter' => (! $client_id || User::hasRankGreaterThan(10000)),
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:150%'
        ],
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                'value' => function ($data) {
                    return $data->getProjectPlatformsList();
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
           /*  'created_on:datetime',*/
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriorityBadge();
                }
            ],
            [
                'attribute' => 'is_lock',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getLockOptions() : null,
                'value' => function ($data) {
                    return $data->getLockBadge();
                }
            ],
           /* [
                'attribute' => 'progress_id',
                'value' => function ($data) {
                    return $data->progress_id;
                }
            ],*/
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Total (Hrs)</a>',
                'value' => function ($data) {
                    return $data->getTotalTime();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Tasks</a>',
                'value' => function ($data) {
                    return $data->getOpenTasksCount();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Estimated Hours </a>',
                'value' => function ($data) {
                    $query = $data->getOpenTasks();
                    $pending_task_time = (int) $query->sum('estimated_time');
                    return round($pending_task_time / 3600, 2);
                }
            ],
            // [
            // 'attribute' => 'planned_end_date',
            // // 'type' => 'timeago',
            // 'filter' => false
            // ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>All($)</a>',
                'filter' => false,
                'visible' => (! $client_id),
                'value' => function ($data) {

                    return $data->getMilestonesTotal();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>UnPaid($)</a>',
                'filter' => false,
                'visible' => (! $client_id),
                'value' => function ($data) {

                    return $data->getMilestonesTotal() - $data->getPaidInvoices();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Exp.($)</a>',
                'filter' => false,
                'visible' => (! $client_id),
                'value' => function ($data) {

                    return $data->getPendingInvoices();
                },
                'footer' => 0
            ],
            [
                'header' => '<a>Releases</a>',
                'filter' => false,
                'value' => function ($data) {
                    $query = $data->getLastReleases(true)->query;
                    $lastRelease = $query->andWhere([
                        'state_id' => ReleaseSheetItem::STATE_RELEASED
                    ])->one();
                    return $lastRelease ? $lastRelease->release_date : '';
                }
            ],
            [
                'header' => '<a>Next Releases</a>',
                'filter' => false,
                'value' => function ($data) {
                    $query = $data->getLastReleases(true)->query;
                    $nextRelease = $query->andWhere([
                        'state_id' => ReleaseSheetItem::STATE_PENDING
                    ])->one();
                    return $nextRelease ? $nextRelease->release_date : '';
                }
            ],

            [
                'attribute' => 'progress_id',
                'format' => 'raw',
                'value' => function ($model) {

                    return Progress::widget([
                        'percent' => $model->progress,
                        'barOptions' => [
                            'class' => $model->getProgressContext()
                        ],
                        'label' => $model->progress
                    ]);
                }
            ],
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'value' => function ($model) {
                    return Progress::widget([
                        'percent' => $model->performance,
                        'barOptions' => [
                            'class' => $model->getContext()
                        ],
                        'label' => $model->performance
                    ]);
                }
            ],
            User::hasRankGreaterThan(9000) ? [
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


