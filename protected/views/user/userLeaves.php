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

  <?php Pjax::begin(['id'=>'leave-request-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'leave-request-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserLeaves()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],
            
            'id',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
                }
                ],
                'start_date:html',
                
                [
                    'header' => "<a> No. of Days </a>",
                    'value' => function ($data) {
                    return $data->getDays();
                    }
                    ],
                    /* 'end_date:datetime',*/
                    'is_halfday:boolean',
                    'is_shortleave:boolean',
                    /* [
                     'attribute' => 'type_id',
                     'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                     'value' => function ($data) {
                     return $data->getType();
                     }
                     ], */
                    /* 'description:html',*/
                    [
                        'attribute' => 'state_id',
                        'format' => 'raw',
                        'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                        'value' => function ($data) {
                        return $data->getStateBadge();
                        }
                        ],
                        /* 'created_on:datetime',*/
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
