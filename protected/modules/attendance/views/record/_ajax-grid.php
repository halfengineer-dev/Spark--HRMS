<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\modules\attendance\models\Event;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\Record $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'record-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false,'timeout' => false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'record-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            /* [
             'attribute' => 'created_by_id',
             'format'=>'raw',
             'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
             ], */
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            [
                'attribute' => 'day',
                'format' => 'raw',
                'value' => function ($data) {
                    return ($data->day != "0000-00-00") ? date("Y-m-d l", strtotime($data->day)) : "";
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
            'is_verified:boolean',
            [
                'attribute' => 'shift_type_id',
                'filter' => isset($searchModel) ? $searchModel->getShiftTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getShiftType();
                }
            ],
            [
                'attribute' => 'is_sick',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('is_sick');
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
                'attribute' => 'events',
                'value' => function ($data) {
                    return $data->getEvents()->count();
                }
            ],
            [
                'attribute' => 'in_time',
                'format' => 'time',
                'value' => function ($data) {
                    return $data->getFirstIn();
                }
            ],
            // 'in_time:time',
            'out_time:time',
            [
                'attribute' => 'total_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getTotalWorkHours();
                }
            ],
            [
                'attribute' => 'actual_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getActualWorkingHours();
                }
            ],
            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

