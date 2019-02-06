<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\Invitation $searchModel
 */

?>
<div class="padding-top">
<?php Pjax::begin(['id'=>'project-invitation-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>
    <?php
    
    echo TGridView::widget([
        'id' => 'project-invitation-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            
            'id',
            'email:email',
            [
                'attribute' => 'role_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRole();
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
            'create_time',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'visible' => User::isAdmin(),
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => function () {
                        return User::isUser();
                    },
                    'update' => function ($data) {
                        return $data->isAllowed();
                    },
                    'delete' => function ($data) {
                        return $data->isAllowed();
                    }
                
                ]
            
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
