<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\SkillProject $searchModel
 */

?>
<div class="card">
	<div class="card-body position-relative">
		<div class="col-sm-12">
            <?php Pjax::begin(['id'=>'skill-project-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

                echo TGridView::widget([
                    'id' => 'skill-project-ajax-grid-view',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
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
                            'attribute' => 'skill_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('skill_id');
                            }
                        ],
                        'skill_level',
                        'created_on:datetime',
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('created_by_id');
                            }
                        ],

                        [
                            'class' => 'app\components\grid\TActionColumn',
                            'header' => '<a>Actions</a>',
                            'template' => '{delete}'
                        ]
                    ]
                ]);
                ?>
            <?php Pjax::end(); ?>
		</div>
	</div>
</div>
