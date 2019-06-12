<?php
use app\components\TGridView;
use app\models\User;
use app\modules\pms\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>
<ul class="pull-right btn-group warning nav navbar-nav">
	<li> <?php if (User::isManager()) echo Html::a('Close Underreview',Url::toRoute(['fix-underreview','id' => $id]),['class'=>'glyphicon glyphicon-check pull-right']);?>
					</li>

</ul>


<?php Pjax::begin(['id'=>'task-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'task-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            /* 'description:html',*/
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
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
                'attribute' => 'priority_id',
                'format' => 'html',
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],

            [
                'attribute' => 'estimated_time',
                'value' => function ($data) {

                    return Task::convert_seconds($data->estimated_time);
                }
            ],
            [
                'attribute' => 'actual_time',
                'value' => function ($data) {
                    return Task::convert_seconds($data->actual_time);
                }
            ],
            'end_date:date',
            [
                'header' => '<a>Timer Status</a>',
                'value' => function ($data) {
                    return ($data->getTimerStatus() != null) ? $data->getTimerStatus() : "";
                }
            ],

            'created_on:datetime',
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

