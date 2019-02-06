<?php
use app\components\TGridView;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\Html;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\ProjectPlatform $searchModel
 */

?>
<div class="padding-top">
<?php Pjax::begin(); ?>
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>

<?php

echo TGridView::widget([
    'id' => 'project-platform-ajax-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'columns' => [
        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
        
        'id',
        'repo_url:url',
        [
            'attribute' => 'type_id',
            'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
            'value' => function ($data) {
                return $data->getPlatform();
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
           
            /* [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ], */
            'created_on:datetime',
            /* 'updated_on:datetime',*/
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{view} {update} {delete}',
            'visibleButtons' => [
                'view' => function () {
                    return User::isUser();
                },
                'update' => function () {
                return User::isUser();
                },
                'delete' => function () {
                    return User::isAdmin();
                }
            
            ]
        ]
    ]
]);
?>
<?php Pjax::end(); ?>
</div>
