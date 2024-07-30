<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Agreement $searchModel
 */

?>

<div class="card">
	<div class="card-body position-relative">
		<div class="col-sm-12">

<?php Pjax::begin(['id'=>'agreement-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'agreement-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            /* 'content:html',*/
            /*'is_scope:boolean',*/
            /*'is_terms:boolean',*/
            /*'is_confidential:boolean',*/
            /*'is_warranty:boolean',*/
            /*'is_liability:boolean',*/
            /*'is_parties:boolean',*/
            /* 'is_mediation:boolean',*/
            /* 'is_miscellaneous:boolean',*/
            /* 'is_payment:boolean',*/
            /* 'is_task:boolean',*/
            /* 'is_deliverable:boolean',*/

                [
                'attribute' => 'type_id',
                'format' => 'raw',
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
            /* [
				'attribute' => 'project_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('project_id');  },
				],*/
            /* 'client_id',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',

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

