<?php
use app\components\grid\TGridView;
use app\models\User;
use app\modules\pms\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Team $searchModel
 */

?>

<?php
// if (! empty($menu))
// echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions'])? $menu['htmlOptions']:null);
?>
<div class="wrapper">
	<div class="card ">
		<div class="card-body position-relative">
			<div class="col-md-12">
<?php Pjax::begin(['id'=>'project-team-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>

 <?php
echo TGridView::widget([
    'id' => 'project-team-grid-view',
    'showFooter' => true,
    'footerRowOptions' => [
        'style' => 'font-weight:bold;color:#ff44ff;font-size:150%'
    ],
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'id',
        [
            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => function ($data) {
                return Html::img($data->user->getImageUrl(250), [
                    'class' => 'img-fluid',
                    'alt' => $data->user,
                    'width' => '100%'
                ]);
            }
        ],
        [

            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('user_id') . $data->user->getPresent();
            }
        ],
        [
            'attribute' => 'skills',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->userSkills;
            }
        ],

        [
            'class' => 'app\components\grid\TSumColumn',
            'attribute' => 'Total Tasks',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->getTasks()
                    ->andWhere([
                    'project_id' => $data->project_id
                ])
                    ->count();
            }
        ],

        [
            'class' => 'app\components\grid\TSumColumn',
            'attribute' => 'Pending Tasks',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->getPendingTasks()
                    ->andWhere([
                    'project_id' => $data->project_id
                ])
                    ->count();
            }
        ],

        [
            'class' => 'app\components\grid\TSumColumn',
            'attribute' => 'Pending Hours',
            'format' => 'raw',
            'value' => function ($data) {

                return $data->getPendingTaskHours();
            }
        ],

        [
            'class' => 'app\components\grid\TSumColumn',
            'attribute' => 'Completed Hours',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getCompletedTaskHours();
            }
        ],

        [
            'attribute' => 'last_work_day',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getLastWorkDay();
            }
        ],

        [

            'header' => '<a>Role Id</a>',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->user->role->title;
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
            'template' => '{delete}',
            'visible' => User::hasRankGreaterThan('1000'),
            'buttons' => [
                'delete' => function ($url, $model, $key) {

                    return Html::a("<span class='fa fa-trash-o' title='Delete'></span> ", [
                        'team/project',
                        'id' => $model->project_id,
                        'action' => 'remove',
                        'user' => $model->user_id
                    ], [
                        'class' => 'btn btn-danger'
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
