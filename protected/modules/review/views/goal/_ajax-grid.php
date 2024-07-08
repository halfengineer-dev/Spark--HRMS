<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\models\User;
use app\modules\review\models\Goal;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\review\models\search\Goal $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php
$id = (! empty($id)) ? $id : '';
Pjax::begin([
    'id' => 'goal-pjax-ajax-grid' . $id,
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'goal-ajax-grid-view' . $id,
        'dataProvider' => $dataProvider,
        'exportable' => true,
        'exportColumns' => Goal::getExportColumn(),
        'emptyCell' => '',
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            'start_date:date',
            'end_date:date',
            /* 'primary_targets:html',*/
            /* 'secondary_targets:html',*/
            /* 'other_targets:html',*/
            [
                'attribute' => 'final_rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getFinalRating();
                },
                'visible' => User::hasDepartment('HR')
            ],
            /* 'comments:html',*/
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
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>

