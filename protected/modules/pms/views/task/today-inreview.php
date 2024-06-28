<?php
use app\components\MassAction;
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>
<div class="wrapper">
	<div class="card">
		<div class="task-index">
			<?=  \app\components\PageHeader::widget(); ?>
 			 </div>

	</div>
	<div class="card ">
		<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">
					
		<?php Pjax::begin(['id'=>'task-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'task-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model, $index, $widget, $grid) {

            return [
                'data-id' => $model->id,
                'style' => "cursor:pointer;",
                'class' => $model->hasTimerOverRun() ? 'table-danger' : 'normal',
                'data-url' => $model->getUrl()
            ];
        },
        'columns' => [
            'id',
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->title . " " . $data->getTimerStatus();
                }
            ],
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->platform;
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getTypes();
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
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            [
                'attribute' => 'estimated_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getEstimatedTime();
                }
            ],
            [
                'attribute' => 'actual_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getActualTime();
                }
            ],
            [
                'attribute' => 'commits',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getCommits()->count();
                }
            ],
            'end_date:datetime',
            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update} {delete}" : "{view}",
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

