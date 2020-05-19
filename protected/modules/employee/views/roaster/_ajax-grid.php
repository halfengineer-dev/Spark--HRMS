<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Roaster $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'roaster-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'roaster-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            // [
            // 'attribute' => 'user_id',
            // 'format' => 'raw',
            // 'value' => function ($data) {
            // return $data->getRelatedDataLink('user_id');
            // }
            // ],
            'start_time:time',
            'lunch_start_time:time',
            'lunch_end_time:time',
            'end_time:time',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'working_in_night_shift:boolean',
            'effective_from_date:date',
            // 'effective_till_date:date',
            /* 'time_tracking_required', */
            'working_hours',
            'leaves_allowed',
            'is_payable:boolean',
            'no_saturday_working',
            'is_on_site:boolean',
            /* ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },],*/
          
            /* 'created_on:datetime',*/
            /* [
				'attribute' => 'manager_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('manager_id');  },
				],*/
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

