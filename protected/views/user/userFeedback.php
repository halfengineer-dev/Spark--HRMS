<?php
use yii\widgets\Pjax;
use app\components\TGridView;
use yii\data\ActiveDataProvider;

?>

<div class=" panel ">
	<div class=" panel-body ">

		<div class=" row ">
				<div class="clearfix"></div>

  <?php Pjax::begin(['id'=>'feedback-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'feedback-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserFeedback()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'goal_id',
                'label' => 'Review Goal',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getRelatedDataLink('goal_id');
                }
                ],
                 'performance',
                 'skill',
                 'hardwork',
                [
                    'attribute' => 'state_id',
                    'format' => 'raw',
                    'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                    'value' => function ($data) {
                    return $data->getStateBadge();
                    }
                    ],
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                            return $data->getRelatedDataLink('created_by_id');
                            }
                            ],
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
