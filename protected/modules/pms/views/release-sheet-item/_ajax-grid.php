<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ReleaseSheetItem $searchModel
 */

?>

            <?php Pjax::begin(['id'=>'release-sheet-item-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

                echo TGridView::widget([
                    'id' => 'release-sheet-item-ajax-grid-view',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => [
                        'class' => 'table table-bordered'
                    ],
                    'columns' => [
                        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

                        'id',
                        [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id');
                            }
                        ],

                        [
                            'attribute' => 'milestone_id',
                            'format' => 'raw',
                            // 'filter' => isset($searchModel) ? $searchModel->getMilestoneOptions() : null,
                            'value' => function ($data) {
                                return isset($data->milestone) ? $data->milestone : '';
                            }
                        ],
                        [
                            'attribute' => 'Manager',
                            'value' => function ($data) {
                                return $data->project->manager;
                            }
                        ],
                        [
                            'attribute' => 'platform_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->platform;
                            }
                        ],
                        [
                            'attribute' => 'Project Tasks',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getProjectTasksQuery()->count();
                            }
                        ],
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
                        [
                            'attribute' => 'testing_count',
                            'value' => function ($data) {
                                return $data->testingcount;
                            }
                        ],
                        'comment:html',
                       /*  [
                            'attribute' => 'release_sheet_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('release_sheet_id');
                            }
                        ], */
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('created_by_id');
                            }
                        ],

                        [
                            'class' => 'app\components\TActionColumn',
                            'header' => '<a>Actions</a>'
                        ]
                    ]
                ]);
                ?>
            <?php Pjax::end(); ?>

<div class="col-12">
	<?php
if (User::hasRankGreaterThan('9000') || User::isAdmin()) {
    echo Html::a('Save', Url::toRoute([
        'today',
        'send' => true
    ]), [
        'class' => 'btn btn-success'
    ]);
}
?>
	</div>



