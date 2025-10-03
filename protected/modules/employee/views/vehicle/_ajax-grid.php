<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Vehicle $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'vehicle-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'vehicle-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                },
                'visible' => User::hasDepartment('HR')
            ],
            'title',
            'vehicle_no',
            [
                'attribute' => 'company_id',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                    return $data->getCompany();
                }
            ],
            /* 'description:html',*/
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
                'attribute' => 'is_lock',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getLockOptions() : null,
                'value' => function ($data) {
                    if ($data->is_lock) {
                        return '<i class="fa fa-unlock text-success" title="Unlocked"></i>';
                    } else {
                        return '<i class="fa fa-lock text-danger" title="Locked"></i>';
                    }
                }
            ],
            /* [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ], */
            'created_on:datetime',
            [
                'class' => 'app\components\grid\TSmartActionColumn',
                'header' => '<a>Actions</a>',
                'enableDelete' => true
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

