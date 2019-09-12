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

  <?php Pjax::begin(['id'=>'document-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'document-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserDocument()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            /* 'content:html',*/
            [
                'attribute' => 'security_type_id',
                'filter' => isset($searchModel) ? $searchModel->getSecurityTypeOptions() : null,
                'value' => function ($data) {
                return $data->getSecurityType();
                }
                ],
                [
                    'attribute' => 'type_id',
                    'format'=>'raw',
                    'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                    'value' => function ($data) { return $data->getRelatedDataLink('type_id');  },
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
