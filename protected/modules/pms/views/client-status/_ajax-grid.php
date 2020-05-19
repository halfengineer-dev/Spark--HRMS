<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ClientStatus $searchModel
 */

?>
<div class="card">
	<div class="card-body position-relative">
		<div class="row mr0">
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

            <?php Pjax::begin(['id'=>'client-status-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

                echo TGridView::widget([
                    'id' => 'client-status-ajax-grid-view',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => [
                        'class' => 'table table-bordered'
                    ],
                    'columns' => [
                        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

                        'id',
                        'date:date',
                        /* [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id');
                            }
                        ],
                        'content:html',*/
                        [
                            'attribute' => 'state_id',
                            'format' => 'raw',
                            'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                            'value' => function ($data) {
                                return $data->getStateBadge();
                            }
                        ],
                        // [
                        // 'attribute' => 'type_id',
                        // 'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                        // 'value' => function ($data) {
                        // return $data->getType();
                        // }
                        // ],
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
                            'header' => '<a>Actions</a>'
                        ]
                    ]
                ]);
                ?>
            <?php Pjax::end(); ?>
        </div>
	</div>
</div>

