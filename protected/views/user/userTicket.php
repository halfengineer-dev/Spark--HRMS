<?php
use yii\widgets\Pjax;
use app\components\TGridView;
use yii\data\ActiveDataProvider;
use app\models\User;

?>

<div class=" panel ">
	<div class=" panel-body ">

		<div class=" row ">
				<div class="clearfix"></div>

  <?php Pjax::begin(['id'=>'ticket-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'ticket-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserTicket()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            [
                'attribute' => 'helpdesk_id',
                'format'=>'raw',
                'value' => function ($data) { return $data->getRelatedDataLink('helpdesk_id');  },
                ],
                [
                    'attribute' => 'type_id',
                    'format'=>'raw',
                    'value' => function ($data) { return $data->getRelatedDataLink('type_id');  },
                    ],
                    [
                        'attribute' => 'state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
                        'value' => function ($data) { return $data->getStateBadge();  },],
                        /* 'conclusion',*/
                    [
                        'attribute' => 'priority_id',
                        'format' => 'raw',
                        'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                        'value' => function ($data) {
                        return $data->getPriority();
                        }
                        ],
                        [
                            'attribute' => 'assign_to_id',
                            'format'=>'raw',
                            'value' => function ($data) { return $data->getRelatedDataLink('assign_to_id');  },
                            ],
                            'created_on:datetime',
                            /* [
                             'attribute' => 'created_by_id',
                             'format'=>'raw',
                             'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
                             ],*/
                            
                            ['class' => 'app\components\TActionColumn','header'=>'<a>Actions</a>'],
                ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
