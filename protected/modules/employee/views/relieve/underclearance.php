<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Relieves'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Clearance Overdue');
;
?>
<div class="wrapper">
	<div class="card">
		<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">

				<input type="button" class="btn btn-info  float-end"
					value="Process Full and Final Payment" id="underclearance-btn">
<?php Pjax::begin(['id'=>'relieve-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'underclearance-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model, $index, $widget, $grid) {

            return [
                'data-id' => $model->id,
                'style' => "cursor:pointer;",
                'class' => $model->isOverdue() ? 'table-danger' : 'normal'
            ];
        },
        'columns' => [
            [
                'class' => 'yii\grid\CheckboxColumn',
                'name' => 'id'
            ],
            'title',
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
            'submit_date:date',
            /* 'reason:html',*/
            'last_working_date:date',
            'settlement_date:date',
            'settlement_amount',
            // 'settlement_mode',
            // 'reference_no',
            /* 'clearance_list', */
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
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
            /* 'conclusion:html',
            
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],*/
            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
	</div>
		</div>
	</div>

</div>
<script>

$('#underclearance-btn').click(function(){ 
    var keys = $('#underclearance-grid-view').yiiGridView('getSelectedRows');
    $.post("#", {ids: keys}, function(result){
       window.location.reload();
    });
});
</script>