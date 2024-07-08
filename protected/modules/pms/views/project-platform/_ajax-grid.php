<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ProjectPlatform $searchModel
 */

?>
<div class="card">
	<div class="card-body position-relative">
		<div class="col-sm-12">

<?php Pjax::begin(['id'=>'project-platform-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-platform-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'attribute' => 'Time Consumed',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getConsumedTaskTime();
                }
            ],

            [
                'attribute' => 'Tasks Time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTaskTime();
                }
            ],
            [
                'attribute' => 'tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTasks()->count();
                }
            ],
            'repo_url:url',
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
                'class' => 'app\components\grid\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : ((User::hasRole("Project Coordinator") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
	</div>
</div>