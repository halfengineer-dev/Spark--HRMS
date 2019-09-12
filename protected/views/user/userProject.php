<?php
use yii\widgets\Pjax;
use app\components\TGridView;
use yii\data\ActiveDataProvider;

?>

<div class=" panel ">
	<div class=" panel-body ">

		<div class=" row ">
				<div class="clearfix"></div>

  <?php Pjax::begin(['id'=>'project-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserProjects()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            [
                'attribute' => 'state_id','format'=>'raw',
                'value' => function ($data) { return $data->getStateBadge();  },],
                'planned_end_date:date',
                [
                    'attribute' => 'company_id',
                    'format'=>'raw',
                    'value' => function ($data) { return $data->getRelatedDataLink('company_id');  },
                    ],
                    [
                        'attribute' => 'manager_id',
                        'format'=>'raw',
                        'value' => function ($data) { return $data->getRelatedDataLink('manager_id');  },
                        ],
                'created_on:datetime',
                    ['class' => 'app\components\TActionColumn','header'=>'<a>Actions</a>'],
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
