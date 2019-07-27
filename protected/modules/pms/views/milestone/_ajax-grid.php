<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Milestone $searchModel
 */

?>

<div class="row mr0">
	<div class="panel-body pr0 text-right">
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
?>
</div>
</div>
<div class="panel">
	<div class="panel-body">
		<div class="col-sm-12">
            <?php Pjax::begin(['id'=>'milestone-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

echo TGridView::widget([
                    'id' => 'milestone-ajax-grid-view',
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
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id');
                            }
                        ],
                        /* 'description:html',*/
                        /* 'planned_start_date:date',*/
                        /* 'planned_end_date:date',*/
                        /* 'actual_start_date:datetime',*/
                        /* 'actual_end_date:datetime',*/
                        [
                            'attribute' => 'state_id',
                            'format' => 'raw',
                            'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                            'value' => function ($data) {
                                return $data->getStateBadge();
                            }
                        ],
                        [
                            'attribute' => 'currency_type',
                            'value' => function ($data) {
                                return $data->getCurrencyType();
                            }
                        ],
                        'amount',
                        /* 'created_on:datetime',*/
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('created_by_id');
                            }
                        ],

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
