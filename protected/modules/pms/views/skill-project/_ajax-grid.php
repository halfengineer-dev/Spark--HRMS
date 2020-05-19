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
		<div class="row mr-0">
			<div class="col-md-12">
				<ul class="btn-group list-inline">
					<li>
                <?php
                if (! empty($menu))
                    echo Html::a($menu['label'], $menu['url'], [
                        'class' => 'btn btn-success'
                    ], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
                ?>
            </li>
				</ul>

			</div>
		</div>
		<div class="col-sm-12">
            <?php Pjax::begin(['id'=>'skill-project-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

                echo TGridView::widget([
                    'id' => 'skill-project-ajax-grid-view',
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
                            'class' => 'app\components\TActionColumn',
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
