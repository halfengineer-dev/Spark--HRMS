<?php
use yii\widgets\Pjax;
use app\components\TGridView;
use yii\data\ActiveDataProvider;

?>

<div class=" panel ">
	<div class=" panel-body ">

		<div class=" row ">
				<div class="clearfix"></div>

  <?php Pjax::begin(['id'=>'user-status-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'user-status-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserStatus()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'date:date',
            'workTime',
            'extraTime',
            'finalTime',
            [
                'attribute' => 'User',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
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
                    'created_on:datetime',
                    [
                        'class' => 'app\components\TActionColumn',
                        'header' => '<a>Actions</a>'
                    ],
                ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
