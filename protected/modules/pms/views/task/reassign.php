<?php
use app\base\BasePageHeader;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\pms\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */
/* @var $form yii\widgets\ActiveForm */

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Task'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Reassign');
;
?>
<div class="wrapper">
	<div class="card">

		<div class="task-index">

<?php echo  BasePageHeader::widget(['model'=>$model]); ?>


  </div>

	</div>
	<div class="card ">
		<div class="content-section">
			<div class="card-body">
				<h5> Currently Assigned To User : <?= User::findOne($model->old_assign_to_id)?></h5>
					
			 <?php

    echo TGridView::widget([
        'id' => 'team-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'attribute' => 'userId',
                'header' => '<a>Id</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user_id;
                }
            ],
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id') . " " . $data->user->getIsPresent(true);
                }
            ],
            [
                'attribute' => 'skills',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->userSkills;
                }
            ],
            [
                'attribute' => 'department_id',
                'header' => '<a>Department</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->department;
                }
            ],
            [
                'attribute' => 'Total Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getTasks()
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->count();
                }
            ],

            [
                'attribute' => 'Pending Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getPendingTasks()
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->count();
                }
            ],
            [
                'attribute' => 'Pending Tasks Hours',
                'format' => 'raw',
                'value' => function ($data) {
                    return round($data->user->getPendingTasks()
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->sum('estimated_time') / 3600);
                }
            ],

            [
                'attribute' => 'Completed Tasks Hours',
                'format' => 'raw',
                'value' => function ($data) {
                    return round($data->user->getTasks()
                        ->where([
                        'in',
                        'state_id',
                        [
                            Task::STATE_UNDERREVIEW,
                            Task::STATE_CLOSED,
                            Task::STATE_FIXED
                        ]
                    ])
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->sum('actual_time') / 3600);
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{reassign}',
                'buttons' => [
                    'reassign' => function ($url, $model, $key) {
                        $options = [
                            'title' => Yii::t('yii', 'View'),
                            'aria-label' => Yii::t('yii', 'View'),
                            'data-pjax' => '0',
                            'class' => 'btn btn-success'
                        ];
                        return Html::a('<span class="glyphicon glyphicon-share-alt"></span> Reassign', Url::toRoute([
                            'task/reassign',
                            'id' => Yii::$app->request->get('id'),
                            'assign_to_id' => $model->user_id
                        ]), $options);
                    }
                ]
            ]
        ]
    ]);
    ?>
</div>
		</div>

	</div>
</div>