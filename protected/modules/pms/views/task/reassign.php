<?php
use app\base\BasePageHeader;
use app\components\TGridView;
use app\models\User;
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
		<div class="content-section clearfix">
			<div class="card-body">

				<div class="col-md-6 offset-md-3">
					<h2> Currently Assigned To User : <?= User::findOne($model->old_assign_to_id)?></h2>
				</div>
			</div>


			<div class="row mr0">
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
            'attribute' => 'project_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('project_id');
            }
        ],
        [
            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('user_id');
            }
        ],
        [
            'attribute' => 'tasks',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->getPendingTasks()->count();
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

            'header' => '<a>Role Id</a>',
            'format' => 'raw',

            'value' => function ($data) {
                return isset($data->user->role) ? $data->user->role->title : "";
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
                    return Html::a('<span class="glyphicon glyphicon-share-alt">Reassign</span>', Url::toRoute([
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