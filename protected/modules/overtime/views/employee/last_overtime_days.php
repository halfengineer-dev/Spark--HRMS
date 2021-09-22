<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\overtime\models\search\Record $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'record-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'record-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            'date:datetime',
            /* 'description:html',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => function ($data) use ($employee) {
                    return $employee->getStateBadge();
                }
            ],
            [
                'label' => 'In Time',
                'format' => 'raw',
                'value' => function ($data) use ($employee) {
                    return $employee->in_time;
                }
            ],
            [
                'label' => 'Out Time',
                'format' => 'raw',
                'value' => function ($data) use ($employee) {
                return $employee->out_time;
                }
                ],
            
            /* 'created_on:datetime',*/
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

