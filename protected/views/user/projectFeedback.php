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

  <?php Pjax::begin(['id'=>'client-feedback-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'client-feedback-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getProjectFeedback()]),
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
                'attribute' => 'project_id',
                'format'=>'raw',
                'value' => function ($data) { return $data->getRelatedDataLink('project_id');  },
                ],
                /* 'content:html',*/
            [
                'attribute' => 'state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
                'value' => function ($data) { return $data->getStateBadge();  },],
                ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
                    'value' => function ($data) { return $data->getType();  },],
                    [
                        'attribute' => 'created_by_id',
                        'format'=>'raw',
                        'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
                        ],
                        /* 'created_on:datetime',*/
                    
                    ['class' => 'app\components\TActionColumn','header'=>'<a>Actions</a>'],
                ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
