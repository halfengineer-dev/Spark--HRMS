<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Goal */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
use app\components\TGridView;
use yii\widgets\Pjax;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goals'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'My');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="goal-index panel-body">
<h3>
<?php echo Yii::t('app','Reviews');?>
</h3>

  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
		
		<?php Pjax::begin(['id'=>'goal-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'goal-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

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
                    'attribute' => 'user_id',
                    'format' => 'raw',
                    'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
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
            'start_date:date',
            'end_date:date',
            /* 'primary_targets:html',*/
            /* 'secondary_targets:html',*/
            /* 'other_targets:html',*/
//             'final_rating',
            /* 'comments:html',*/
           
          /*   [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
           
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ], */
            'created_on:datetime',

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

</div>

