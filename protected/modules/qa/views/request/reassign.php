<?php
use app\base\BasePageHeader;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\qa\models\Request;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Request */
/* @var $form yii\widgets\ActiveForm */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'QA'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Request'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');

?>
<div class="wrapper">
	<div class="card">
		<div class="request-index">
            <?php echo  BasePageHeader::widget(['model'=>$model]); ?>
         </div>
	</div>
	<div class="card">

		<div class="content-section">
			<div class="card-body">
				<div class="row mb-3">
					<div class="col-md-8">
						<h5> Currently Assigned To User : <?= User::findOne($model->assign_to_id)?></h5>
					</div>
					<div class="col-md-4 text-end"><?php echo Html::a('<i class="glyphicon glyphicon-plus"></i> QA Team',Url::toRoute(['request/qa-reassign','id' => $model->id]),['class'=>' btn btn-warning'])?></div>
				</div>
				
	 <?php

echo TGridView::widget([
    'id' => 'team-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        [
            'attribute' => 'userId',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user_id;
            }
        ],
        [
            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => function ($data) {
                return Html::img($data->user->getImageUrl(250), [
                    'class' => 'img-fluid',
                    'alt' => $data->user,
                    'width' => '100px'
                ]);
            }
        ],
        [
            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('user_id') . " " . $data->user->getPresent();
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
            'attribute' => 'Total Requests',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->getRequests()
                    ->andWhere([
                    'project_id' => $data->project_id
                ])
                    ->count();
            }
        ],
        [
            'attribute' => 'Pending Requests',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->getPendingRequests()
                    ->andWhere([
                    'project_id' => $data->project_id
                ])
                    ->count();
            }
        ],
        [
            'attribute' => 'Completed Requests Hours',
            'format' => 'raw',
            'value' => function ($data) {
                return round($data->user->getRequests()
                    ->where([
                    'in',
                    'state_id',
                    [
                        Request::STATE_COMPLETED
                    ]
                ])
                    ->andWhere([
                    'project_id' => $data->project_id
                ])
                    ->sum('actual_time') / 3600);
            }
        ],
        [
            'class' => 'app\components\grid\TActionColumn',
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
                        'request/reassign',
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