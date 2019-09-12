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

  <?php Pjax::begin(['id'=>'login-history-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'login-history-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getLoginHistory()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getRelatedDataLink('user_id');
                }
                ],
                'user_ip',
                'user_agent',
                /* 'failer_reason',*/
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
                        /* 'code',*/
                        'created_on:datetime',
                        
                        [
                            'class' => 'app\components\TActionColumn',
                            'template' => '{view} {delete}',
                            'header' => '<a>Actions</a>'
                        ]
                ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
