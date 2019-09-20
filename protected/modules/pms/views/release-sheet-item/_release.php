<?php
use app\components\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ReleaseSheet $searchModel
 */

?>


<div class="panel">
	<div class="panel-body">

		<div class="row mr0">
			<div class="col-sm-12 ">
				<br>
				<ul class="btn-group list-inline">
					<li>
                   <?php
                if (! empty($menu))
                    echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
                ?>
</li>
				</ul>
			</div>
		</div>

		<div class="row mr0">
			<div class="col-sm-12 ">
<?php Pjax::begin(['id'=>'release-sheet-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'release-sheet-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'enableRowClick' => false,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            [
                'header' => '<a>Date</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->releaseSheet->date;
                }
            ],
            [
                'header' => '<a>Manager</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->project->manager;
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
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->type;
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
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a("<span class='fa fa-eye' title='View'></span> ", [
                            'release-sheet/view/' . $model->release_sheet_id
                        ], [
                            'class' => 'btn btn-success'
                        ]);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a("<span class='fa fa-trash-o' title='Delete'></span> ", [
                            'release-sheet/delete/' . $model->release_sheet_id
                        ], [
                            'class' => 'btn btn-danger',
                            'data-confirm' => Yii::t ( 'yii', 'Are you sure you want to delete this item?' ),
                            'data-method' => 'post'
                        ]);
                    }
                ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>


