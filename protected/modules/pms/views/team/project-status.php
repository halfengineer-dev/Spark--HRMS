<?php

use app\components\TGridView;
use yii\widgets\Pjax;
/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ProjectStatus $searchModel
 */

?>
<div class="wrapper">
	<div class=" panel ">

		<div class="project-status-view panel-body">
			<h3>
			<?php echo Yii::t('app','Project Statuses')?>
			
			</h3>
		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php Pjax::begin(['id'=>'project-status-pjax-grid']); ?>
    <?php echo TGridView::widget([
    	'id' => 'project-status-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions'=>['class'=>'table table-bordered'],
        'columns' => [
            'id',
            'date:date',
            /* 'release_info:html',*/
            /* 'work_done:html',*/
            /* 'work_pending:html',*/
            [
                'attribute' => 'work_time',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->convert_seconds($data->work_time);
                }
                ],
            /* 'rate',*/
            [
			'attribute' => 'state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
			'value' => function ($data) { return $data->getStateBadge();  },],
            ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },],
            [
				'attribute' => 'project_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('project_id');  },
				],
            /* 'created_on:datetime',*/
            [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],

            ['class' => 'app\components\TActionColumn','header'=>'<a>Actions</a>'],
        ],
    ]); ?>
<?php Pjax::end(); ?>
</div>
</div>
</div>


