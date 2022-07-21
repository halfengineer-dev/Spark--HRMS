<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\Platform;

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
        '/pms/report/missing-release'
    ],
    'method' => "GET",
    'options' => [
        'class' => 'row'
    ]
]);
?>
     	
			<div class="col-sm-6">
					<label>Platform</label>
            <?php
            echo Html::dropDownList('platform_id', Html::encode($platform_id), ArrayHelper::map(Platform::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Platform---',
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

        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:150%'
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
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriorityBadge();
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

            [
                'header' => '<a>Perf.</a>',
                'value' => function ($data) {
                    return $data->getPerformance();
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                'value' => function ($data) {
                    return $data->getProjectPlatformsList();
                }
            ],
            [
                'header' => '<a> Status</a>',
                'value' => function ($data) {
                    return $data->getPendingProjectStatuses()->count();
                }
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


