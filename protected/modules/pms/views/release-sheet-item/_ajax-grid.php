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
                    'showFooter' => true,
                    'tableOptions' => [
                        'class' => 'table table-bordered'
                    ],
                    'columns' => [
                        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

                        // 'id',
                        'release_date:date',
                        [
                            'attribute' => 'Manager',
                            'value' => function ($data) {
                                return $data->project->manager;
                            }
                        ],
                        [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id', true);
                            }
                        ],
                        [
                            'attribute' => 'Project State',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->project->state;
                            }
                        ],

                        [
                            'attribute' => 'platform_id',
                            'format' => 'raw',
                            'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('platform_id');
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

                        [
                            'class' => 'app\components\grid\TSumColumn',
                            'attribute' => 'Project Tasks',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getProjectTasksQuery()->count();
                            }
                        ],
                        [
                            'attribute' => 'mergeCount',
                            'value' => function ($data) {
                                return $data->project->getUnapprovedGitMergesCount();
                            }
                        ],

                        'comment:html',

                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                            return $data->getRelatedDataLink('created_by_id')  . $data->project->manager->getPresent();
                            }
                        ],
                        [
                            'label' => 'Last Release',
                            'value' => function ($data) {
                                return $data->getLastRelease();
                            }
                        ],
                        [
                            'class' => 'app\components\grid\TSumColumn',
                            'label' => 'Work Done (Hr)',
                            'value' => function ($data) {
                                return $data->getReleaseTime();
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



