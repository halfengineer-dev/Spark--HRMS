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

  <?php Pjax::begin(['id'=>'file-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'file-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getUserFile()]),
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'name',
                'format' => 'raw',
                'value' => function ($data) {
                return (string) $data;
                }
                ],
                'size:shortSize',
                'key',
                'model_type',
                'model_id',
                /* 'project_id',*/
                [
                    'attribute' => 'type_id',
                    'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                    'value' => function ($data) {
                    return $data->getType();
                    }
                    ],
                    /* 'create_time:datetime',*/
                    [
                        'attribute' => 'created_by_id',
                        'format' => 'raw',
                        'value' => function ($data) {
                        return $data->getRelatedDataLink('created_by_id');
                        }
                        ],
                        
                        [
                            'class' => 'app\components\TActionColumn',
                            'template' => '{view}{delete}',
                            'header' => '<a>Actions</a>'
                        ]
                ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
