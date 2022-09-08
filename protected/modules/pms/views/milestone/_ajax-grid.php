<?php
use app\components\grid\TGridView;
use app\models\User;
use app\modules\pms\models\Milestone;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Milestone $searchModel
 */

?>
<div class="card">
	<div class="card-body position-relative">
		<div class="row mr0">
			<div class="col-md-12">
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], [
        'class' => 'btn btn-success'
    ], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
?>
</div>
		</div>

		<div class="col-sm-12">
            <?php

            Pjax::begin([
                'id' => 'milestone-pjax-ajax-grid',
                'enablePushState' => false,
                'enableReplaceState' => false
            ]);
            ?>
                <?php

                echo TGridView::widget([
                    'id' => 'milestone-ajax-grid-view',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'showFooter' => true,
                    'footerRowOptions' => [
                        'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
                    ],
                    'rowOptions' => function ($model, $index, $widget, $grid) {

                        return [
                            'data-id' => $model->id,
                            'style' => "cursor:pointer;",
                            'class' => $model->isDelayed() ? 'lesshour' : 'normal',
                            'data-url' => $model->getUrl()
                        ];
                    },
                    'columns' => [
                        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

                        'id',
                        'title',
                        'code',

                      /*   [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id');
                            }
                        ], */
                        'is_extended:boolean',
                        'is_funded:boolean',
                        /* 'description:html',*/
                        // 'planned_start_date:date',
                        [
                            'class' => 'app\components\grid\TSumColumn',
                            'attribute' => 'estimated_time'
                        ],
                        [
                            'class' => 'app\components\grid\TSumColumn',
                            'label' => 'Actual Time',
                            'format' => 'raw',
                            'visible' => User::hasRankGreaterThan(9000),
                            'value' => function ($data) {
                                return Yii::$app->formatter->asHours($data->getTasks()
                                    ->sum('actual_time'));
                            }
                        ],
                        'planned_end_date:date',
                        'actual_start_date:datetime',
                        'actual_end_date:datetime',
                        [
                            'class' => 'app\components\grid\TSumColumn',
                            'attribute' => 'Total Tasks',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getTasks()->count();
                            }
                        ],

                        [
                            'class' => 'app\components\grid\TSumColumn',
                            'attribute' => 'Pending Tasks',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getPendingTasks()->count();
                            }
                        ],
                        [
                            'attribute' => 'amountCurrency',
                            'format' => 'raw',
                            'visible' => isset($searchModel) ? $searchModel->showAmount() : false,
                            'footer' => Milestone::getTotalAmount($dataProvider->query)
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
                            'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                            'value' => function ($data) {
                                return $data->getType();
                            }
                        ],

                        'created_on:datetime',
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
            <?php

            Pjax::end();
            ?>
		</div>
	</div>
</div>