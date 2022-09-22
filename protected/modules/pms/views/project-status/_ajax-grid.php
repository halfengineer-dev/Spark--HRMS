<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ProjectStatus $searchModel
 */

?>
<div class="card">
	<div class="card-body position-relative">
		<div class="row mr0">
			<div class="col-md-12">
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], [
        'class' => ' btn btn-success'
    ], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
if (User::hasDepartment('HR') || User::isAdmin()) {
    echo Html::a('Approve All', Url::toRoute([
        'project-status/verify-project',
        'id' => Yii::$app->request->get('id')
    ]), [
        'class' => 'btn btn-primary float-right'
    ]);
}
?>
</div>
		</div>

		<div class="col-sm-12">
            <?php Pjax::begin(['id'=>'project-status-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

                echo TGridView::widget([
                    'id' => 'project-status-ajax-grid-view',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'columns' => [
                        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

                        'id',
                        'date:date',
                        /* 'release_info:html',*/
                        /* 'work_done:html',*/
                        /* 'work_pending:html',*/
                        'workTime',

                        [
                            'attribute' => 'rate',
                            'format' => 'raw',
                            'visible' => User::isAdmin(),
                            'value' => function ($data) {
                                return $data->rate;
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
                                return $data->getType();
                            }
                        ],
                        [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id');
                            },
                            'visible' => empty($menu)
                        ],
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('created_by_id');
                            },
                            'visible' => ! empty($menu)
                        ],
                        'created_on:datetime',

                        [
                            'class' => 'app\components\TActionColumn',
                            'template' => User::isAdmin() ? "{view} {update}{delete}" : "{view} {update}",
                            'header' => '<a>Actions</a>'
                        ]
                    ]
                ]);
                ?>
            <?php Pjax::end(); ?>
		</div>
	</div>
</div>
