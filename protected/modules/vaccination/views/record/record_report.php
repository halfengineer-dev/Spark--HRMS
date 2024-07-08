<?php
use app\base\TPageHeader;
use app\components\grid\TGridView;
use yii\widgets\Pjax;
use app\modules\vaccination\models\Record;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\User */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');

?>
<div class="wrapper">
	<div class="user-index card">
		<?=  TPageHeader::widget(); ?>
	</div>
	<div class="card">
		<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
		<?php Pjax::begin(['id'=>'record-pjax-grid']); ?>
		<?php

echo TGridView::widget([
    'id' => 'user-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'exportable' => true,
    'columns' => [
        'id',
        'full_name',
        'email:email',
            /* 'password',*/
            /* 'date_of_birth:date',*/
            /* 'gender',*/
            /* 'about_me',*/
            /* 'contact_no',*/
            /* 'address',*/
            /* 'latitude',*/
            /* 'longitude',*/
            /* 'city',*/
            /* 'country',*/
            /* 'zipcode',*/
            /* 'language',*/
            /* ['attribute' => 'profile_file','filter'=>$searchModel->getFileOptions(),
			'value' => function ($data) { return $data->getFileOptions($data->profile_file);  },],*/
            /* 'tos',*/
           // 'role_id',
        		
        	[
            'attribute' => 'role_id',
            'filter' => $searchModel->getRoleOptions(),
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('role_id');
            }
        ],
        [
            'label' => 'Dose Type',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getUserDose();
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
            'attribute' => 'type_id',
            'header' => '<a>Department</a>',
            'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('type_id');
            }
        ],
        'created_on:datetime',
        [
            'class' => 'app\components\grid\TActionColumn',
            'template' => '{view} {update} {delete}',
            'header' => '<a>Actions</a>'
        ]
    ]
]);
?>
<?php Pjax::end(); ?>
		</div>
	</div>
</div>




