<?php
use app\base\BasePageHeader;
use app\components\TGridView;
use app\models\User;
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
			<h3> Currently Assigned To User : <?= User::findOne($model->assign_to_id)?></h3>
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
            'attribute' => 'requests',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->getPendingRequests()->count();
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